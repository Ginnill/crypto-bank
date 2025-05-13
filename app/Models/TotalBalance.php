<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TotalBalance extends Model
{
    protected $table = 'total_balances';

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
