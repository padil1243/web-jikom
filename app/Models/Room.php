<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use HasFactory;

class Room extends Model
{
    
    protected $fillable = [
        'room_type_id',
        'room_number',
        'status',
        'hotel_id',
    ];

    public function roomType()
    {
        
        return $this->belongsTo(RoomType::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    // Pastikan juga kamu punya relasi ke RoomType jika ingin menampilkan detail tipe
   
}
