<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Tour extends Model
{
    protected $fillable = [
        'destination_id',
        'category_id',
        'base_price_usd',
        'duration_days',
        'min_group_size',
        'max_group_size',
        'featured',
        'status',
        'avg_rating',
        'review_count'
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function category()
    {
        return $this->belongsTo(TourCategory::class);
    }

    public function translations()
    {
        return $this->hasMany(TourTranslation::class);
    }

    public function itineraries()
    {
        return $this->hasMany(TourItinerary::class);
    }

    public function extras()
    {
        return $this->hasMany(TourExtra::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'tour_tag');
    }

    public function media()
    {
        return $this->hasManyThrough(
            Media::class,
            Mediaable::class,
            'model_id',
            'id',
            'id',
            'media_id'
        )->where('mediaables.model_type', self::class)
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

    public function clearMediaCollection($collectionName = 'default')
    {
        $mediaIds = $this->mediaables()->whereHas('media', function ($query) use ($collectionName) {
            $query->where('collection_name', $collectionName);
        })->pluck('media_id');

        // Delete files from storage
        Media::whereIn('id', $mediaIds)->each(function ($media) {
            \Storage::disk($media->disk)->delete($media->path);
        });

        // Delete media records
        Media::whereIn('id', $mediaIds)->delete();

        // Delete mediaable records
        $this->mediaables()->whereIn('media_id', $mediaIds)->delete();
    }
}
