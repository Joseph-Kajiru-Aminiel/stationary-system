<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'description', 'image', 'icon', 'is_active'];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected function getImageUrlAttribute(): string
    {
        $path = $this->image;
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

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
