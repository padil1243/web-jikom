<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'hotel_id',
        'guest_id',
        'room_id',
        'check_in',
        'check_out',
        'total_price',
        'status',
    ];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * Relasi ke Payment
     * Sangat penting agar admin bisa membuat tagihan otomatis di tabel payments
     */
    public function payment()
    {
        return $this->hasOne(Payment::class, 'booking_id');
    }

    public function restaurantOrders()
{
    // Menggunakan guest_id karena tadi kamu bilang tidak ada booking_id di tabel resto
    return $this->hasMany(\App\Models\RestaurantOrder::class, 'guest_id', 'guest_id');
}

    public function roomType()
    {
        return $this->hasOneThrough(
            RoomType::class,
            Room::class,
            'id', // Foreign key on rooms table
            'id', // Foreign key on room_types table
            'room_id', // Local key on bookings table
            'room_type_id' // Local key on rooms table
        );
    }
}