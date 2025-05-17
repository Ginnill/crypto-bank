<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TotalBalance extends Model
{
    protected $fillable = [
        'user_id',
        'balance',
        'paid_fees'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
