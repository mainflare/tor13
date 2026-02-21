<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripForm extends Model
{
    protected $table = "trip_forms";

    protected $fillable = [
        'tour_id',
        'name',
        'email',
        'nationality',
        'phone',
        'arrival_date',
        'departure_date',
        'noOfAdults',
        'noOfChildren',
        'noOfInfants',
        'budget',
        'flight_offer',
        'destinations',
        'message',
    ];

    protected $casts = [
        'noOfAdults' => 'integer',
        'noOfChildren' => 'integer',
        'noOfInfants' => 'integer',
    ];

    /**
     * Get the tour that the trip form belongs to.
     */
    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}
