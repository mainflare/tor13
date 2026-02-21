<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'category_id',
        'author_id',
        'status',
        'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function translations()
    {
        return $this->hasMany(BlogPostTranslation::class);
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

    /**
     * Calculate reading time based on content
     */
    public function getReadingTime()
    {
        $translation = $this->translate();
        if (!$translation || !$translation->content) {
            return 5; // default
        }

        $wordCount = str_word_count(strip_tags($translation->content));
        $readingTime = ceil($wordCount / 200); // Average reading speed: 200 words per minute

        return max(1, $readingTime); // Minimum 1 minute
    }
}
