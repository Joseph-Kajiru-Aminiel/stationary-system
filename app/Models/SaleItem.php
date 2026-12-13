<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id', 'product_id', 'quantity', 'unit_price', 'buy_price', 'cost_price', 'line_total', 'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'buy_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'line_total' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (SaleItem $item): void {
            if ($item->isDirty('buy_price') && ! $item->isDirty('cost_price')) {
                $item->cost_price = $item->buy_price;
            } elseif ($item->isDirty('cost_price')) {
                $item->buy_price = $item->cost_price;
            }

            if ($item->line_total === null && $item->subtotal === null && $item->unit_price !== null && $item->quantity !== null) {
                $computed = (float) $item->unit_price * (int) $item->quantity;
                $item->line_total = $computed;
                $item->subtotal = $computed;
            } elseif ($item->isDirty('line_total') && ! $item->isDirty('subtotal')) {
                $item->subtotal = $item->line_total;
            } elseif ($item->isDirty('subtotal')) {
                $item->line_total = $item->subtotal;
            }
        });
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
