<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use App\Models\Config;

class PageSeo extends Model
{
    protected $fillable = ['key', 'robots', 'schema_type', 'include_featured_tours'];

    protected $casts = [
        'include_featured_tours' => 'boolean',
    ];

    protected static function booted()
    {
        static::saved(function ($pageSeo) {
            $pageSeo->clearCache();
        });

        static::deleted(function ($pageSeo) {
            $pageSeo->clearCache();
        });
    }

    public function clearCache()
    {
        $locales = array_keys(Config::getSupportedLocales());
        foreach ($locales as $locale) {
            Cache::forget("page_seo_{$this->key}_{$locale}");
        }
    }

    public static function getCached(string $key, ?string $locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        $cacheKey = "page_seo_{$key}_{$locale}";

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($key, $locale) {
            $pageSeo = self::where('key', $key)->with('translations')->first();

            if (!$pageSeo) {
                return null;
            }

            $translation = $pageSeo->translate($locale);

            if ($translation) {
                $translation->setRelation('pageSeo', $pageSeo);
            }

            return $translation;
        });
    }

    public function translations()
    {
        return $this->hasMany(PageSeoTranslation::class);
    }

    public function translate($locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        return $this->translations->filter(function ($translation) use ($locale) {
            return trim($translation->locale) === $locale;
        })->first();
    }
}
