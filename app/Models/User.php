<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'eco_points',
        'level',
        'profile_photo',
        'bio',
        'location',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function scans()
    {
        return $this->hasMany(WasteScan::class);
    }

    public function pickups()
    {
        return $this->hasMany(Pickup::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function apiKeys()
    {
        return $this->hasMany(ApiKey::class);
    }

    public function ecoProducts()
    {
        return $this->hasMany(EcoProduct::class);
    }

    public function ecoOrders()
    {
        return $this->hasMany(EcoOrder::class, 'buyer_id');
    }

    public function redemptions()
    {
        return $this->hasMany(Redemption::class);
    }

    public function wasteExchanges()
    {
        return $this->hasMany(WasteExchange::class);
    }
}
