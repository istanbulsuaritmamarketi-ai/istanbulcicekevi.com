<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'campaign_price',
        'cost_price',
        'image_path',
        'is_active',
        'in_stock',
        'has_free_installation',
        'warranty_period',
        'has_cash_on_delivery',
        'custom_badge',
        'technical_features',
        'seo_title',
        'seo_description'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'campaign_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'is_active' => 'boolean',
        'in_stock' => 'boolean',
        'has_free_installation' => 'boolean',
        'has_cash_on_delivery' => 'boolean',
    ];

    public function getStockAttribute(): int
    {
        return $this->attributes['stock'] ?? ($this->in_stock ? 20 : 0);
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if ($this->campaign_price && $this->campaign_price < $this->price && $this->price > 0) {
            return (int) round((($this->price - $this->campaign_price) / $this->price) * 100);
        }
        return null;
    }

    public function getEffectivePriceAttribute(): float
    {
        return ($this->campaign_price && $this->campaign_price < $this->price) ? (float) $this->campaign_price : (float) $this->price;
    }

    public function getImageUrlAttribute(): string
    {
        return \App\Support\MediaUrl::resolve($this->image_path);
    }

    public function getCardImageUrlAttribute(): string
    {
        return \App\Support\MediaUrl::resolve($this->image_path, 'card');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function brands()
    {
        return $this->belongsToMany(Brand::class, 'brand_product');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }

    public function getAverageRatingAttribute(): float
    {
        if (array_key_exists('approved_reviews_avg', $this->attributes)) {
            return round((float) ($this->attributes['approved_reviews_avg'] ?: 5.0), 1);
        }
        return round((float) ($this->approvedReviews()->avg('rating') ?: 5.0), 1);
    }

    public function getReviewCountAttribute(): int
    {
        if (array_key_exists('approved_reviews_count', $this->attributes)) {
            return (int) $this->attributes['approved_reviews_count'];
        }
        return (int) $this->approvedReviews()->count();
    }
}
