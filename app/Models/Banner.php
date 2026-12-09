<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'image',
        'link',
    ];

    public function getImageUrlAttribute(): string
    {
        return MediaUrl::resolve($this->image, 'images/banner.png');
    }
}
