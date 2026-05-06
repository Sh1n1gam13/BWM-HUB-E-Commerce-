<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'starting_price', 'image', 'features',
        'delivery_time', 'is_featured', 'is_active'
    ];

    protected $casts = [
        'features' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->morphMany(OrderItem::class, 'orderable');
    }
    public function reviews()
{
    return $this->morphMany(Review::class, 'reviewable');
}

public function wishlists()
{
    return $this->morphMany(Wishlist::class, 'wishlistable');
}

public function carts()
{
    return $this->morphMany(Cart::class, 'cartable');
}
}