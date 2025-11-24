<?php

namespace App\Models;

use App\Models\Discount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'description', 'price'];

    protected $appends = ['total_stock', 'discounted_price', 'active_discount'];

    protected static function booted()
    {
        static::deleting(function ($product) {
            foreach ($product->images as $image) {
                Storage::delete(str_replace('/storage', 'public', $image->path));
                $image->delete();
            }

            $product->reviews()->delete();
            $product->wishlists()->delete();
            $product->discounts()->detach();
            $product->orders()->detach();
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_product')->withPivot('quantity', 'price');
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function discounts()
    {
        return $this->belongsToMany(Discount::class, 'discount_product');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    public function getTotalStockAttribute()
    {
        return $this->images->sum('stock');
    }
    public function getActiveDiscountAttribute()
    {
        $now = Carbon::now();

        // Priority 1: Check for a specific, valid discount on this product
        $specificDiscount = $this->discounts()
            ->where('active', true)
            ->where('valid_from', '<=', $now)
            ->where('valid_to', '>=', $now)
            ->first();

        if ($specificDiscount) {
            return $specificDiscount;
        }

        // Priority 2: Check for a global, valid discount
        return Discount::where('active', true)
            ->where('valid_from', '<=', $now)
            ->where('valid_to', '>=', $now)
            ->whereDoesntHave('products') // This ensures it's a global discount
            ->first();
    }

    public function getDiscountedPriceAttribute()
    {
        $discount = $this->getActiveDiscountAttribute();

        if (!$discount) {
            return $this->price;
        }

        if ($discount->type === 'percentage') {
            return $this->price - ($this->price * ($discount->discount_value / 100));
        }

        if ($discount->type === 'fixed') {
            return max(0, $this->price - $discount->discount_value);
        }

        return $this->price;
    }
}
