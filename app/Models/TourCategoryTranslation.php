<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourCategoryTranslation extends Model
{
    protected $fillable = [
        'category_id',
        'locale',
        'name',
        'slug',
        'description'
    ];

    public function category()
    {
        return $this->belongsTo(TourCategory::class);
    }
}
