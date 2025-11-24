<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable = ['code', 'type', 'discount_value', 'valid_from', 'valid_to', 'active'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'discount_product');
    }
}
