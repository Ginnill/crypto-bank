<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'review_status',
        'extermal_user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
