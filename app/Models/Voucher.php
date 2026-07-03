<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    protected $fillable = [
        'code', 'name', 'type', 'value', 'min_purchase', 'max_discount',
        'quota', 'used_count', 'starts_at', 'expired_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'expired_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isValidFor(int $subtotal): bool
    {
        if (! $this->is_active) return false;
        if ($this->subtotal_below_minimum($subtotal)) return false;
        if ($this->expired_at && now()->greaterThan($this->expired_at)) return false;
        if ($this->starts_at && now()->lessThan($this->starts_at)) return false;
        if (! is_null($this->quota) && $this->used_count >= $this->quota) return false;

        return true;
    }

    protected function subtotal_below_minimum(int $subtotal): bool
    {
        return $subtotal < $this->min_purchase;
    }

    public function calculateDiscount(int $subtotal): int
    {
        if ($this->type === 'percentage') {
            $discount = (int) round($subtotal * $this->value / 100);
            if ($this->max_discount) {
                $discount = min($discount, $this->max_discount);
            }
            return $discount;
        }

        // nominal
        return min($this->value, $subtotal);
    }
}
