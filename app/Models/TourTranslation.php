<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourTranslation extends Model
{
    protected $fillable = [
        'tour_id',
        'locale',
        'title',
        'slug',
        'short_description',
        'long_description',
        'itinerary',
        'highlights',
        'seo_title',
        'seo_description',
        'published_at'
    ];

    protected $casts = [
        'highlights' => 'array',
        'published_at' => 'datetime',
    ];

    public function getHighlightsAttribute($value)
    {
        $highlights = json_decode($value, true);
        if (!is_array($highlights)) {
            return [];
        }

        // Check if it's the new format (with excluded flag) or old format (simple strings)
        if (isset($highlights[0]) && is_array($highlights[0]) && isset($highlights[0]['item'])) {
            return $highlights; // Already in the correct format
        }

        // Convert old format (array of strings) to new format (array of objects)
        return collect($highlights)->map(function ($item) {
            if (is_string($item)) {
                return ['item' => $item, 'excluded' => false];
            }
            return $item;
        })->toArray();
    }

    public function setHighlightsAttribute($value)
    {
        if (is_array($value)) {
            // Store the full structure with item and excluded flag
            $this->attributes['highlights'] = json_encode($value);
        } else {
            $this->attributes['highlights'] = $value;
        }
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}
