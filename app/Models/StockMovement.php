<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id', 'user_id', 'type', 'quantity', 'balance_after', 'note', 'reason',
    ];

    protected function casts(): array
    {
        return ['quantity' => 'integer', 'balance_after' => 'integer'];
    }

    protected static function booted(): void
    {
        static::saving(function (StockMovement $movement): void {
            $movement->note = $movement->note ?: $movement->reason;
            $movement->reason = $movement->reason ?: $movement->note;
            if ($movement->balance_after === null && $movement->product_id) {
                $movement->balance_after = (int) (Product::whereKey($movement->product_id)->value('stock') ?? 0);
            }
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
