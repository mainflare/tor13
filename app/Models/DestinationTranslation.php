<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DestinationTranslation extends Model
{
    protected $fillable = [
        'destination_id',
        'locale',
        'name',
        'slug',
        'description',
        'seo_title',
        'seo_description'
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}
