<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantOrder extends Model
{
    protected $fillable = [
        'hotel_id',
        'guest_id',
        'total_price',
        'status',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(RestaurantOrderDetail::class);
    }

    // Relasi untuk mengakses semua menu dari order ini
    public function restaurantMenus()
    {
        return $this->hasManyThrough(
            RestaurantMenu::class,
            RestaurantOrderDetail::class,
            'restaurant_order_id', // Foreign key di restaurant_order_details
            'id', // Foreign key di restaurant_menus
            'id', // Local key di restaurant_orders
            'restaurant_menu_id' // Local key di restaurant_order_details
        );
    }
}
