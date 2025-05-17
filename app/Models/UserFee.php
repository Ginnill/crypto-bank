<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserFee extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'fee'
    ];
}
