<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'meta', 'image', 'price', 'old_price', 'stock', 'rating',
        'description', 'is_deal', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_deal' => 'boolean',
        'is_active' => 'boolean',
        'rating' => 'float',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getDiscountPercentAttribute(): int
    {
        if (! $this->old_price || $this->old_price <= $this->price || $this->old_price <= 0) {
            return 0;
        }

        return (int) round((1 - $this->price / $this->old_price) * 100);
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
