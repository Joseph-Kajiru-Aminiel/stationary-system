<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrintJob extends Model
{
    protected $fillable = [
        'customer_id', 'file_path', 'size', 'color_mode', 'copies', 'service',
        'estimated_price', 'status',
    ];

    protected function casts(): array
    {
        return ['copies' => 'integer', 'estimated_price' => 'decimal:2'];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
