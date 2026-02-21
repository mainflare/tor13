<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testmonial extends Model
{
    protected $fillable = [
        'user_name',
        'message',
        'rating',
        'origin',
        'locale',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    /**
     * Get all media for the testimonial.
     */
    public function media()
    {
        return $this->morphToMany(Media::class, 'model', 'mediaables')
            ->withPivot('order_index')
            ->orderBy('mediaables.order_index');
    }

    /**
     * Get the user image (first media item).
     */
    public function getUserImageAttribute()
    {
        $media = $this->media()->first();
        return $media ? $media->path : null;
    }

    /**
     * Get the user image URL.
     */
    public function getUserImageUrlAttribute()
    {
        $media = $this->media()->first();
        return $media ? asset('storage/' . $media->path) : null;
    }

    /**
     * Attach media to the testimonial.
     */
    public function attachMedia($mediaId, $orderIndex = 0)
    {
        return $this->media()->attach($mediaId, ['order_index' => $orderIndex]);
    }

    /**
     * Detach media from the testimonial.
     */
    public function detachMedia($mediaId = null)
    {
        if ($mediaId) {
            return $this->media()->detach($mediaId);
        }
        return $this->media()->detach();
    }
}
