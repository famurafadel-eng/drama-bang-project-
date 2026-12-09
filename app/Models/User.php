<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Support\MediaUrl;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'profile_picture',
    'name', 
    'email', 
    'password',
    'role',
    ])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function topUps()
    {
        return $this->hasMany(CoinTopUp::class);
    }

    public function unlockedEpisodes()
    {
        return $this->hasMany(UnlockedEpisode::class);
    }

    public function watchProgress()
    {
        return $this->hasMany(WatchProgress::class);
    }

    public function watchlists()
    {
        return $this->hasMany(Watchlist::class);
    }

    public function coinClaims()
    {
        return $this->hasMany(CoinClaim::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }

    public function getProfilePictureUrlAttribute(): string
    {
        return MediaUrl::resolve($this->profile_picture, 'images/profile.png');
    }

    protected static function boot     ()
    {
        parent::boot();

        static::created(function ($user) {
            $user->wallet()->create([
                'coin_balance' => 0,
            ]);
        });
    }
}
