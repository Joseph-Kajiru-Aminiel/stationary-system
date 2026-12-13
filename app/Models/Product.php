<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'barcode', 'description', 'image',
        'buy_price', 'sell_price', 'old_price', 'offer_price', 'stock', 'min_stock',
        'low_stock_alert', 'unit', 'is_featured', 'is_active',
    ];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'buy_price' => 'decimal:2',
            'sell_price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'offer_price' => 'decimal:2',
            'stock' => 'integer',
            'min_stock' => 'integer',
            'low_stock_alert' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product): void {
            if ($product->isDirty('min_stock')) {
                $product->low_stock_alert = $product->min_stock;
            } elseif ($product->isDirty('low_stock_alert')) {
                $product->min_stock = $product->low_stock_alert;
            }
        });
    }

    protected function getImageUrlAttribute(): string
    {
        $path = $this->image;
        if (! $path && $this->relationLoaded('images')) {
            $path = $this->images->first()?->path;
        } elseif (! $path) {
            $path = $this->images()->value('path');
        }

        if (! $path) {
            return asset('images/product-placeholder.svg');
        }
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        if (file_exists(public_path($path))) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }

    public function isLowStock(): bool
    {
        return (int) $this->stock <= (int) $this->min_stock;
    }

    public function hasLossPrice(): bool
    {
        return (float) $this->sell_price < (float) $this->buy_price;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }
}
