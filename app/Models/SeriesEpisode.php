<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;

class SeriesEpisode extends Model
{
    protected $fillable = [
        'series_id',
        'episode_number',
        'title',
        'description',
        'video',
        'is_locked',
        'unlock_cost',
    ];

    protected $casts = [
        'is_locked' => 'boolean',
        'unlock_cost' => 'integer',
    ];

    public function series()
    {
        return $this->belongsTo(Series::class);
    }

    public function unlockedEpisodes()
    {
        return $this->hasMany(UnlockedEpisode::class, 'episode_id');
    }

    public function watchProgress()
    {
        return $this->hasMany(WatchProgress::class);
    }

    public function getVideoUrlAttribute(): ?string
    {
        return MediaUrl::resolve($this->video, 'videos/drama-1.mp4');
    }

    public function isUnlockedFor(?User $user): bool
    {
        if (! $this->is_locked || $this->unlock_cost <= 0) {
            return true;
        }

        if (! $user) {
            return false;
        }

        return $this->unlockedEpisodes()
            ->where('user_id', $user->id)
            ->exists();
    }
}
