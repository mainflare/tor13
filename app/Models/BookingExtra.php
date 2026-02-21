<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingExtra extends Model
{
    protected $fillable = [
        'booking_id',
        'name',
        'price',
        'quantity'
    ];
}
