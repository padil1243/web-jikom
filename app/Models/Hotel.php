<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = [
        'name',
        'kota',
        'alamat',
        'deskripsi',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function roomType()
    {
        return $this->hasMany(RoomType::class);

    }

    public function guest()
    {
        return $this->hasMany(Guest::class);
    }
}
