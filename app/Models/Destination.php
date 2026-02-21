<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'country_id',
        'location',
        'featured',
        'position'
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function translations()
    {
        return $this->hasMany(DestinationTranslation::class);
    }

    public function tours()
    {
        return $this->hasMany(Tour::class);
    }
}