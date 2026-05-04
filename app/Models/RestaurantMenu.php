<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantMenu extends Model
{
    protected $fillable = [
        'hotel_id',
        'name',
        'description',
        'price',
        'foto_url',
    ];
}
