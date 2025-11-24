<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'guest_name',
        'guest_email',
        'guest_address',
        'phone_number',
        'shipping_receiver_name',
        'shipping_receiver_phone',
        'shipping_address',
        'shipping_province',
        'shipping_city',
        'shipping_district',
        'shipping_postal_code',
        'shipping_notes',
        'shipping_method',
        'payment_method',
        'subtotal',
        'shipping_cost',
        'discount_amount',
        'total_amount',
        'notes',
        'status',
        'payment_status',
        'snap_token',
        'midtrans_order_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_product')->withPivot('quantity', 'price');
    }
}
