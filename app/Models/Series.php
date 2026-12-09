<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;

class Series extends Model
{
    protected $fillable = [
        'genre_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'age_rating',
        'release_year',
        'is_trending',
        'is_top_choice',
    ];

    protected $casts = [
        'is_trending' => 'boolean',
        'is_top_choice' => 'boolean',
    ];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function episodes()
    {
        return $this->hasMany(SeriesEpisode::class)->orderBy('episode_number');
    }

    public function watchlists()
    {
        return $this->hasMany(Watchlist::class);
    }

    public function getThumbnailUrlAttribute(): string
    {
        return MediaUrl::resolve($this->thumbnail, 'images/short-drama-1.png');
    }
}
