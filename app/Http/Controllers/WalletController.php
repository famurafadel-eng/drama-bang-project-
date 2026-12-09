<?php

namespace App\Http\Controllers;

use App\Models\CoinClaim;
use App\Models\CoinPackage;
use App\Models\CoinTopUp;
use App\Models\UnlockedEpisode;
use App\Models\Wallet;
use App\Models\WatchProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $wallet = $user->wallet()->firstOrCreate([], ['coin_balance' => 0]);

        $packages = CoinPackage::where('is_active', true)->get();
        $topUps = CoinTopUp::with('package')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $unlockedHistory = UnlockedEpisode::with(['seriesEpisode.series'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $claimedToday = CoinClaim::where('user_id', $user->id)
            ->whereDate('claim_date', today())
            ->exists();

        return view('wallet.top-up', compact(
            'wallet',
            'packages',
            'topUps',
            'unlockedHistory',
            'claimedToday'
        ));
    }

    public function claimDaily(): RedirectResponse
    {
        $user = Auth::user();
        $dailyBonus = 15;

        $claimed = DB::transaction(function () use ($user, $dailyBonus): bool {
            $exists = CoinClaim::where('user_id', $user->id)
                ->whereDate('claim_date', today())
                ->exists();

            if ($exists) {
                return false;
            }

            CoinClaim::create([
                'user_id' => $user->id,
                'claim_date' => today(),
                'coins_awarded' => $dailyBonus,
            ]);

            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
            if (! $wallet) {
                $wallet = $user->wallet()->create(['coin_balance' => 0]);
            }

            $wallet->increment('coin_balance', $dailyBonus);

            return true;
        });

        if (! $claimed) {
            return back()->with('error', 'Bonus koin harian hari ini sudah Anda klaim. Kembali lagi besok!');
        }

        return back()->with('success', "Berhasil klaim bonus harian +{$dailyBonus} Koin!");
    }

    public function topUp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'coin_package_id' => ['required', 'exists:coin_packages,id'],
            'payment_method' => ['required', 'in:QRIS,Transfer Bank,E-Wallet'],
            'checkout_mode' => ['required', 'in:instant,pending'],
            'promo_code' => ['nullable', 'string', 'max:32'],
        ]);

        $package = CoinPackage::whereKey($validated['coin_package_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $promoCode = strtoupper(trim((string) ($validated['promo_code'] ?? '')));
        $promoBonus = $promoCode === 'DRAMABARU' ? 20 : 0;
        $totalCoins = $package->coin_amount + $package->bonus_amount + $promoBonus;

        $user = Auth::user();
        $isInstant = $validated['checkout_mode'] === 'instant';

        $topUp = DB::transaction(function () use ($user, $package, $totalCoins, $validated, $promoCode, $promoBonus, $isInstant): CoinTopUp {
            $topUp = CoinTopUp::create([
                'code' => 'TOPUP-' . strtoupper(Str::random(8)),
                'user_id' => $user->id,
                'coin_package_id' => $package->id,
                'coin_amount' => $totalCoins,
                'amount' => $package->price,
                'status' => $isInstant ? 'success' : 'pending',
                'payment_method' => $validated['payment_method'],
                'promo_code' => $promoBonus > 0 ? $promoCode : null,
            ]);

            if ($isInstant) {
                $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
                if (! $wallet) {
                    $wallet = $user->wallet()->create(['coin_balance' => 0]);
                }

                $wallet->increment('coin_balance', $totalCoins);
            }

            return $topUp;
        });

        if ($isInstant) {
            $promoMsg = $promoBonus > 0 ? " (termasuk bonus promo +{$promoBonus} koin)" : '';

            return back()->with('success', "Pembayaran {$topUp->code} berhasil! +{$totalCoins} Koin{$promoMsg} sudah masuk ke dompet Anda.");
        }

        return back()->with('success', "Transaksi {$topUp->code} dibuat dengan status Pending. Admin dapat mengonfirmasi di Panel Admin.");
    }

    public function profile(): View
    {
        $user = Auth::user();
        $wallet = $user->wallet()->firstOrCreate([], ['coin_balance' => 0]);

        $watchHistory = WatchProgress::with(['seriesEpisode.series.genre'])
            ->where('user_id', $user->id)
            ->orderByDesc('updated_at')
            ->take(8)
            ->get();

        $stats = [
            'unlocked_count' => $user->unlockedEpisodes()->count(),
            'watchlist_count' => $user->watchlists()->count(),
            'topup_count' => $user->topUps()->where('status', 'success')->count(),
        ];

        return view('profile.index', compact('user', 'wallet', 'watchHistory', 'stats'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $data = ['name' => $validated['name']];
        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
