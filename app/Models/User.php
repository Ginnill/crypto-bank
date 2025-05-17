<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'name',
        'email',
        'password',
        'terms',
        'phone',
        'country',
        'state',
        'city',
        'address',
        'address2',
        'postal_code',
        'cpf',
        'cnpj',
        'card_id',
        'driver_license',
        'passport_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function totalBalance()
    {
        return $this->hasOne(TotalBalance::class);
    }

    public function coinBalance()
    {
        return $this->hasMany(CoinBalance::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function account()
    {
        return $this->hasOne(Account::class);
    }

    public function wallets()
    {
        return $this->hasMany(Wallet::class);
    }

    public function userFees()
    {
        return $this->hasMany(UserFee::class);
    }
}
