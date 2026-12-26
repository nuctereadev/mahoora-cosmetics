<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'brand_id', 'name', 'filter', 'image', 'price', 'old_price', 'discount',
        'rating', 'reviews', 'has_shades', 'is_best', 'is_new', 'is_discount',
        'description', 'stock', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'has_shades' => 'boolean',
        'is_best' => 'boolean',
        'is_new' => 'boolean',
        'is_discount' => 'boolean',
        'is_active' => 'boolean',
    ];

    public const FILTERS = [
        'makeup' => 'آرایشی',
        'skin' => 'مراقبت پوست',
        'hair' => 'مراقبت مو',
        'care' => 'مراقبتی',
        'kids' => 'کودک',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price);
    }
}
