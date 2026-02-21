<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourExtra extends Model
{
    protected $fillable = [
        'tour_id',
        'code',
        'title',
        'price_usd',
        'per_person'
    ];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}
