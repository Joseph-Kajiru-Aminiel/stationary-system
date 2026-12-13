<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'name', 'phone', 'email', 'address', 'notes', 'debt_limit'];

    protected function casts(): array
    {
        return ['debt_limit' => 'decimal:2'];
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function debts(): HasMany
    {
        return $this->hasMany(Debt::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function payments(): HasManyThrough
    {
        return $this->hasManyThrough(Payment::class, Sale::class, 'customer_id', 'sale_id', 'id', 'id');
    }

    public function getTotalDebtAttribute(): float
    {
        if (array_key_exists('sales_sum_balance', $this->attributes)) {
            return (float) ($this->attributes['sales_sum_balance'] ?? 0);
        }

        return (float) $this->sales()
            ->whereIn('status', ['partial', 'unpaid', 'debt'])
            ->sum('balance');
    }
}
