<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Country extends Model
{
    protected $fillable = [
        'country_code',
        'name',
        'flag',
        'iso2',
        'lat',
        'long',
        'active',
        'position'
    ];

    public function translations()
    {
        return $this->hasMany(CountryTranslation::class);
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

    public function getImageUrlAttribute()
    {
        $media = $this->media()->first();
        if ($media) {
            if ($media->disk === 'public') {
                return asset('storage/' . $media->path);
            }
            return Storage::disk($media->disk)->path($media->path);
        }
        return null;
    }

    public function getTranslatedNameAttribute()
    {
        $currentLocale = app()->getLocale();
        $translation = $this->translations()->where('locale', $currentLocale)->first();
        if ($translation && $translation->name) {
            return $translation->name;
        }
        return $this->name;
    }

    public function getTranslatedDescriptionAttribute()
    {
        $currentLocale = app()->getLocale();
        $translation = $this->translations()->where('locale', $currentLocale)->first();
        return $translation ? $translation->description : null;
    }

    public function getDisplayNameAttribute()
    {
        // First try to get the translated name for the current locale
        $translation = $this->translations()->where('locale', app()->getLocale())->first();
        if ($translation && $translation->name) {
            return $translation->name;
        }

        // Fallback to the direct name field
        if ($this->name) {
            return $this->name;
        }

        // Last resort fallback to ISO2 code
        return $this->iso2 ?? 'Unknown Country';
    }
}
