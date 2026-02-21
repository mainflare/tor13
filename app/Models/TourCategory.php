<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class TourCategory extends Model
{
    protected $fillable = [
        'parent_id',
        'position'
    ];

    public function parent()
    {
        return $this->belongsTo(TourCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(TourCategory::class, 'parent_id');
    }

    public function translations()
    {
        return $this->hasMany(TourCategoryTranslation::class, 'category_id');
    }

    public function media()
    {
        return $this->hasManyThrough(
            Media::class,
            Mediaable::class,
            'model_id', // Foreign key on Mediaable table
            'id', // Foreign key on Media table
            'id', // Local key on TourCategory table
            'media_id' // Local key on Mediaable table
        )->where('mediaables.model_type', self::class)
            ->orderBy('mediaables.order_index');
    }

    public function mediaables()
    {
        return $this->hasMany(Mediaable::class, 'model_id')
            ->where('model_type', self::class)
            ->orderBy('order_index');
    }

    public function addMedia($file, $collectionName = 'default', $orderIndex = null)
    {
        // Generate UUID for the media
        $uuid = Str::uuid();

        // Store the file
        $path = $file->store('tour-categories', 'public');

        // Create media record
        $media = Media::create([
            'uuid' => $uuid,
            'model_type' => self::class,
            'file_name' => $file->getClientOriginalName(),
            'disk' => 'public',
            'path' => $path,
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'collection_name' => $collectionName,
            'order_index' => $orderIndex ?? 0,
            'custom_properties' => json_encode([]),
            'generated_conversions' => json_encode([])
        ]);

        // Create mediaable relationship
        Mediaable::create([
            'media_id' => $media->id,
            'model_type' => self::class,
            'model_id' => $this->id,
            'order_index' => $orderIndex ?? 0
        ]);

        return $media;
    }

    public function clearMediaCollection($collectionName = 'default')
    {
        $mediaIds = $this->mediaables()->whereHas('media', function ($query) use ($collectionName) {
            $query->where('collection_name', $collectionName);
        })->pluck('media_id');

        // Delete files from storage
        Media::whereIn('id', $mediaIds)->each(function ($media) {
            Storage::disk($media->disk)->delete($media->path);
        });

        // Delete media records
        Media::whereIn('id', $mediaIds)->delete();

        // Delete mediaable records
        $this->mediaables()->whereIn('media_id', $mediaIds)->delete();
    }
}
