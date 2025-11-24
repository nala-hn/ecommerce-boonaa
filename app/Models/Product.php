<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'description', 'price'];

    protected $appends = ['total_stock'];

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
}
