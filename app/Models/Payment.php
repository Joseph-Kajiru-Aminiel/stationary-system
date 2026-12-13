<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Payment extends Model
{
    protected $fillable = [
        'sale_id', 'user_id', 'method', 'reference', 'transaction_reference', 'amount', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'paid_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::saving(function (Payment $payment): void {
            $payment->reference = $payment->reference ?: $payment->transaction_reference;
            $payment->transaction_reference = $payment->transaction_reference ?: $payment->reference;

            if ($payment->payable_type === Sale::class && $payment->sale_id === null) {
                $payment->sale_id = $payment->payable_id;
            }
            if ($payment->sale_id !== null && $payment->payable_type === null) {
                $payment->payable_type = Sale::class;
                $payment->payable_id = $payment->sale_id;
            }
            $payment->paid_at ??= now();
        });
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payable(): MorphTo
    {
        return $this->morphTo();
    }
}
