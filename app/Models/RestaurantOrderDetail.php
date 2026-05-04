<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantOrderDetail extends Model
{
    protected $fillable = [
        'restaurant_order_id',
        'restaurant_menu_id',
        'quantity',
        'price',
    ];

    public function restaurantOrder()
    {
        return $this->belongsTo(RestaurantOrder::class);
    }

    public function restaurantMenu()
    {
        return $this->belongsTo(RestaurantMenu::class);
    }
}