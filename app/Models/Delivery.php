<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    protected $fillable = [
        'order_id', 'driver_id', 'status', 'fee', 'taken_at', 'completed_at', 'estimated_at',
    ];

    protected function casts(): array
    {
        return [
            'taken_at' => 'datetime',
            'completed_at' => 'datetime',
            'estimated_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function isOverdue(): bool
    {
        return $this->estimated_at
            && now()->greaterThan($this->estimated_at)
            && ! in_array($this->status, ['completed']);
    }
}
