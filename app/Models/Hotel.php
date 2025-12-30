<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;
    protected $fillable = [
        'hotel_name',
        'no_of_rooms',
        'state_located',
        'address',
        'no_of_room_categories',
        'contact_1',
        'contact_2'
    ];
}
