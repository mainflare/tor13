<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactForm extends Model
{
    protected $table = "contact_forms";

    protected $fillable = [
        'name',
        'email',
        'nationality',
        'phone',
        'arrival_date',
        'departure_date',
        'noOfAdults',
        'noOfChildren',
        'noOfInfants',
        'destination',
        'flight_offer',
        'message',
    ];

    protected $casts = [
        'noOfAdults' => 'integer',
        'noOfChildren' => 'integer',
        'noOfInfants' => 'integer',
        'flight_offer' => 'boolean',
        'arrival_date' => 'date',
        'departure_date' => 'date',
    ];
}
