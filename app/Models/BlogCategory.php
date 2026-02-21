<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    protected $fillable = [
        'parent_id',
        'position',
        'type'
    ];

    // Type constants
    const TYPE_GENERAL = 'general';
    const TYPE_COUNTRY = 'country';
    const TYPE_INTEREST = 'interest';
    const TYPE_DESTINATION = 'destination';
    const TYPE_FOOD_CULTURE = 'food_culture';
    const TYPE_ATTRACTION = 'attraction';
    const TYPE_TRAVEL_TIP = 'travel_tip';

    public static function getTypes()
    {
        return [
            self::TYPE_GENERAL => 'General',
            self::TYPE_COUNTRY => 'Country',
            self::TYPE_INTEREST => 'Interest',
            self::TYPE_DESTINATION => 'Destination',
            self::TYPE_FOOD_CULTURE => 'Food & Culture',
            self::TYPE_ATTRACTION => 'Attraction',
            self::TYPE_TRAVEL_TIP => 'Travel Tip',
        ];
    }

    public function parent()
    {
        return $this->belongsTo(BlogCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(BlogCategory::class, 'parent_id');
    }

    public function posts()
    {
        return $this->hasMany(BlogPost::class, 'category_id');
    }

    public function translations()
    {
        return $this->hasMany(BlogCategoryTranslation::class);
    }

    public function media()
    {
        return $this->morphToMany(Media::class, 'model', 'mediaables')
            ->withPivot('order_index')
            ->orderBy('mediaables.order_index');
    }

    public function mediaables()
    {
        return $this->hasMany(Mediaable::class, 'model_id')
            ->where('model_type', self::class)
            ->orderBy('order_index');
    }

    public function translate($locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        return $this->translations->filter(function ($translation) use ($locale) {
            return trim($translation->locale) === $locale;
        })->first();
    }

    public function getFeaturedImage()
    {
        $media = $this->media()->first();
        if ($media) {
            if ($media->disk === 'public') {
                return asset('storage/' . $media->path);
            }
            return asset($media->path);
        }
        return null;
    }
}
