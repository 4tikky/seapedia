<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    protected $fillable = ['user_id', 'balance'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function topUp(int $amount, string $description = 'Top up saldo'): void
    {
        $this->increment('balance', $amount);
        $this->transactions()->create([
            'type' => 'topup',
            'amount' => $amount,
            'description' => $description,
        ]);
    }

    public function debit(int $amount, string $description = 'Pembayaran pesanan'): bool
    {
        if ($this->balance < $amount) {
            return false;
        }

        $this->decrement('balance', $amount);
        $this->transactions()->create([
            'type' => 'debit',
            'amount' => $amount,
            'description' => $description,
        ]);

        return true;
    }
}
