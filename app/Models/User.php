<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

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

    // ==== Relasi ====

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function store(): HasOne
    {
        // relasi seller -> toko miliknya
        return $this->hasOne(Store::class);
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function orders(): HasMany
    {
        // sebagai buyer
        return $this->hasMany(Order::class);
    }

    public function deliveries(): HasMany
    {
        // sebagai driver
        return $this->hasMany(Delivery::class, 'driver_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // ==== Helper role ====

    public function hasRole(string $roleName): bool
    {
        return $this->roles()->where('name', $roleName)->exists();
    }

    public function getActiveRole(): ?string
    {
        return session('active_role');
    }
}
