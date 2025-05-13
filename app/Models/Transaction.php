<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'coin',
        'transaction_type',
        'status',
        'address',
        'hash',
        'network',
        'fee',
        'markup',
        'markup_total',
        'priceWithoutMarkup'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
