<?php

namespace App\Models;



use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable
{


    protected $guarded = [];


    protected $hidden = [
        'password',
        'remember_token',
    ];



    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',

            'password' => 'hashed',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class);
    }

    public function wishlist()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function walletTransactions()
    {
        return $this->hasMany(Wallet::class);
    }

    public function rewards()
{
    return $this->hasMany(UserReward::class);
}
    
}
