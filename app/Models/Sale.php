<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'customer_id', 'user_id', 'invoice_no', 'invoice_number', 'subtotal', 'discount',
        'tax', 'total', 'paid_amount', 'paid', 'balance', 'status', 'sold_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'paid' => 'decimal:2',
            'balance' => 'decimal:2',
            'sold_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Sale $sale): void {
            if (! $sale->invoice_no && ! $sale->invoice_number) {
                $generated = static::generateInvoiceNumber();
                $sale->invoice_no = $generated;
                $sale->invoice_number = $generated;
            } else {
                $sale->invoice_no = $sale->invoice_no ?: $sale->invoice_number;
                $sale->invoice_number = $sale->invoice_number ?: $sale->invoice_no;
            }

            $sale->subtotal ??= 0;
            $sale->discount ??= 0;
            $sale->tax ??= 0;
            $sale->total ??= max(0, (float) $sale->subtotal - (float) $sale->discount + (float) $sale->tax);

            if ($sale->isDirty('paid_amount') && ! $sale->isDirty('paid')) {
                $sale->paid = $sale->paid_amount;
            } elseif ($sale->isDirty('paid')) {
                $sale->paid_amount = $sale->paid;
            } elseif ($sale->exists && $sale->getRawOriginal('paid_amount') === null) {
                $sale->paid_amount = $sale->paid;
            } else {
                $sale->paid_amount ??= ($sale->paid ?? 0);
                $sale->paid ??= $sale->paid_amount;
            }

            if ($sale->total !== null && $sale->paid_amount !== null) {
                $sale->balance = max(0, (float) $sale->total - (float) $sale->paid_amount);
            }

            $sale->sold_at ??= $sale->created_at ?? now();
        });
    }

    public static function generateInvoiceNumber(): string
    {
        $prefix = 'INV-'.now()->format('Ymd').'-';
        $latest = static::withTrashed()
            ->where('invoice_no', 'like', $prefix.'%')
            ->orderByDesc('invoice_no')
            ->value('invoice_no');

        $next = $latest ? ((int) substr($latest, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function debts(): MorphMany
    {
        return $this->morphMany(Debt::class, 'debtable');
    }
}
