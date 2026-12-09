<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoinClaim extends Model
{
    protected $fillable = [
        'user_id',
        'claim_date',
        'coins_awarded',
    ];

    protected $casts = [
        'claim_date' => 'date',
        'coins_awarded' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
