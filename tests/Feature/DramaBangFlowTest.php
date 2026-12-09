<?php

use App\Models\CoinPackage;
use App\Models\CoinTopUp;
use App\Models\Series;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('renders home catalog, genre filter, and search results', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Janji di Senja Jakarta')
        ->assertSee('Bayangan di Lantai 13');

    $this->get(route('home', ['genre' => 'thriller']))
        ->assertOk()
        ->assertSee('Bayangan di Lantai 13');

    $this->get(route('home', ['q' => 'Jakarta']))
        ->assertOk()
        ->assertSee('Janji di Senja Jakarta');
});

it('registers a new user with 25 welcome coins', function () {
    $response = $this->post(route('register.submit'), [
        'name' => 'Penonton Baru',
        'email' => 'baru@dramabang.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ]);

    $response->assertRedirect(route('home'));

    $user = User::where('email', 'baru@dramabang.com')->firstOrFail();
    expect($user->wallet->coin_balance)->toBe(25);
});

it('allows claiming daily bonus once per day', function () {
    $user = User::where('email', 'user@dramabang.com')->firstOrFail();
    $initialBalance = $user->wallet->coin_balance;

    $this->actingAs($user)
        ->post(route('wallet.claim-daily'))
        ->assertRedirect();

    expect($user->wallet->fresh()->coin_balance)->toBe($initialBalance + 15);

    // Second claim on the same day must not add coins
    $this->actingAs($user)
        ->post(route('wallet.claim-daily'))
        ->assertSessionHas('error');

    expect($user->wallet->fresh()->coin_balance)->toBe($initialBalance + 15);
});

it('processes instant top-up with promo code and pending top-up', function () {
    $user = User::where('email', 'user@dramabang.com')->firstOrFail();
    $package = CoinPackage::firstOrFail();
    $initialBalance = $user->wallet->coin_balance;

    $this->actingAs($user)->post(route('wallet.top-up.store'), [
        'coin_package_id' => $package->id,
        'payment_method' => 'QRIS',
        'checkout_mode' => 'instant',
        'promo_code' => 'dramabaru',
    ])->assertSessionHas('success');

    $expectedGain = $package->coin_amount + $package->bonus_amount + 20;
    expect($user->wallet->fresh()->coin_balance)->toBe($initialBalance + $expectedGain);

    $this->actingAs($user)->post(route('wallet.top-up.store'), [
        'coin_package_id' => $package->id,
        'payment_method' => 'Transfer Bank',
        'checkout_mode' => 'pending',
    ])->assertSessionHas('success');

    expect(CoinTopUp::where('user_id', $user->id)->where('status', 'pending')->count())->toBeGreaterThanOrEqual(2);
    expect($user->wallet->fresh()->coin_balance)->toBe($initialBalance + $expectedGain);
});

it('unlocks locked episode using coins and saves watch progress', function () {
    $user = User::where('email', 'user@dramabang.com')->firstOrFail();
    $series = Series::where('slug', 'janji-di-senja-jakarta')->firstOrFail();
    $lockedEp = $series->episodes()->where('episode_number', 4)->firstOrFail();
    $beforeBalance = $user->wallet->coin_balance;

    $this->actingAs($user)
        ->post(route('series.unlock', [$series, 4]))
        ->assertRedirect(route('series.watch', [$series, 4]));

    expect($user->wallet->fresh()->coin_balance)->toBe($beforeBalance - $lockedEp->unlock_cost);
    expect($lockedEp->isUnlockedFor($user->fresh()))->toBeTrue();

    $this->actingAs($user)
        ->postJson(route('series.progress', [$series, 4]), [
            'seconds' => 45,
            'is_completed' => true,
        ])
        ->assertOk()
        ->assertJson([
            'status' => 'ok',
            'last_watched_at' => '00:00:45',
            'is_completed' => true,
        ]);
});

it('toggles watchlist and enforces admin panel access control', function () {
    $user = User::where('email', 'user@dramabang.com')->firstOrFail();
    $admin = User::where('email', 'admin@dramabang.com')->firstOrFail();
    $series = Series::where('slug', 'misi-pelabuhan-sunda')->firstOrFail();

    $this->actingAs($user)->post(route('series.watchlist.toggle', $series))->assertRedirect();
    $this->actingAs($user)->get(route('watchlist.index'))->assertOk()->assertSee($series->title);

    // Regular user cannot access Filament admin
    $this->actingAs($user)->get('/admin')->assertForbidden();

    // Admin can access all Filament admin pages
    $this->actingAs($admin)->get('/admin')->assertOk();
    $this->actingAs($admin)->get('/admin/users')->assertOk();
    $this->actingAs($admin)->get('/admin/wallets')->assertOk();
    $this->actingAs($admin)->get('/admin/coin-packages')->assertOk();
    $this->actingAs($admin)->get('/admin/coin-top-ups')->assertOk();
    $this->actingAs($admin)->get('/admin/genres')->assertOk();
    $this->actingAs($admin)->get('/admin/series')->assertOk();
    $this->actingAs($admin)->get('/admin/banners')->assertOk();
    $this->actingAs($admin)->get('/admin/unlocked-episodes')->assertOk();
});

it('blocks unlocking episode when coin balance is insufficient and renders profile page', function () {
    $user = User::where('email', 'user@dramabang.com')->firstOrFail();
    $user->wallet->update(['coin_balance' => 5]);

    $series = Series::where('slug', 'janji-di-senja-jakarta')->firstOrFail();
    $lockedEp = $series->episodes()->where('episode_number', 4)->firstOrFail();

    $this->actingAs($user)
        ->post(route('series.unlock', [$series, 4]))
        ->assertRedirect(route('wallet.top-up'))
        ->assertSessionHas('error');

    expect($lockedEp->isUnlockedFor($user->fresh()))->toBeFalse();

    $this->actingAs($user)->get(route('series.show', $series))->assertOk()->assertSee($series->title);
    $this->actingAs($user)->get(route('series.watch', [$series, 1]))->assertOk();
    $this->actingAs($user)->get(route('wallet.top-up'))->assertOk()->assertSee('TOPUP-DEMO001');
    $this->actingAs($user)->get(route('profile.index'))->assertOk()->assertSee($user->name);
});
