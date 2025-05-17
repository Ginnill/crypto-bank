<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoinBalance extends Model
{
    protected $fillable = [
        'user_id',
        'coin',
        'balance'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
