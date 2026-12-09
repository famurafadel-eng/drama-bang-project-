<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnlockedEpisode extends Model
{
    protected $fillable = [
        'user_id',
        'episode_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seriesEpisode()
    {
        return $this->belongsTo(SeriesEpisode::class, 'episode_id');
    }
}
