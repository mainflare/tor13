<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSeoTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'page_seo_id',
        'locale',
        'title',
        'description',
        'keywords',
        'og_title',
        'og_description',
        'og_image',
        'json_ld',
        'disable_auto_schema',
    ];

    protected $casts = [
        'json_ld' => 'array',
        'disable_auto_schema' => 'boolean',
    ];

    protected $touches = ['pageSeo'];

    public function pageSeo()
    {
        return $this->belongsTo(PageSeo::class);
    }

    public function generateSchema()
    {
        if ($this->disable_auto_schema) {
            return $this->json_ld ? (is_string($this->json_ld) ? json_decode($this->json_ld, true) : $this->json_ld) : null;
        }

        if (!$this->pageSeo || !$this->pageSeo->schema_type) {
            return $this->json_ld ? (is_string($this->json_ld) ? json_decode($this->json_ld, true) : $this->json_ld) : null;
        }

        $url = url()->current();
        try {
            if (\Illuminate\Support\Facades\Route::has($this->pageSeo->key)) {
                $routeName = $this->pageSeo->key;
                $defaultLocale = config('localization.default_locale', 'en');

                if ($this->locale !== $defaultLocale) {
                    $routeName = "localized.{$routeName}";
                    $url = route($routeName, ['locale' => $this->locale]);
                } else {
                    $url = route($routeName);
                }
            }
        } catch (\Exception $e) {
            // Fallback to current URL
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $this->pageSeo->schema_type,
            'name' => $this->title ?? config('app.name'),
            'description' => $this->description,
            'url' => $url,
        ];

        if ($this->pageSeo->schema_type === 'TravelAgency') {
            $schema['name'] = 'Sunraa Tours';

            if ($this->pageSeo->include_featured_tours) {
                $tours = \App\Models\Tour::where('featured', true)
                    ->where('status', 'published')
                    ->with(['translations', 'media'])
                    ->take(6)
                    ->get();

                $offers = [];
                foreach ($tours as $tour) {
                    $trans = $tour->translate($this->locale);
                    if (!$trans) continue;

                    $image = null;
                    $media = $tour->media->first();
                    if ($media) {
                         $image = $media->disk === 'public' ? asset('storage/' . $media->path) : asset($media->path);
                    }

                    $offers[] = [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Trip',
                            'name' => $trans->title,
                            'description' => \Illuminate\Support\Str::limit(strip_tags($trans->short_description ?? $trans->long_description ?? ''), 150),
                            'image' => $image,
                            'url' => route($this->locale === config('localization.default_locale', 'en') ? 'tours.show' : 'localized.tours.show',
                                $this->locale === config('localization.default_locale', 'en')
                                    ? ['slug' => $trans->slug]
                                    : ['locale' => $this->locale, 'slug' => $trans->slug]
                            ),
                        ],
                        'price' => $tour->base_price_usd,
                        'priceCurrency' => 'USD',
                    ];
                }

                if (!empty($offers)) {
                    $schema['hasOfferCatalog'] = [
                        '@type' => 'OfferCatalog',
                        'name' => 'Featured Tours',
                        'itemListElement' => $offers
                    ];
                }
            }
        } elseif ($this->pageSeo->schema_type === 'ItemList') {
            $tours = \App\Models\Tour::where('status', 'published')
                ->with(['translations', 'media'])
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();

            $itemListElement = [];
            foreach ($tours as $index => $tour) {
                $trans = $tour->translate($this->locale);
                if (!$trans) continue;

                $image = null;
                $media = $tour->media->first();
                if ($media) {
                     $image = $media->disk === 'public' ? asset('storage/' . $media->path) : asset($media->path);
                }

                $itemListElement[] = [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'item' => [
                        '@type' => 'Trip',
                        'name' => $trans->title,
                        'description' => \Illuminate\Support\Str::limit(strip_tags($trans->short_description ?? $trans->long_description ?? ''), 150),
                        'image' => $image,
                        'url' => route($this->locale === config('localization.default_locale', 'en') ? 'tours.show' : 'localized.tours.show',
                            $this->locale === config('localization.default_locale', 'en')
                                ? ['slug' => $trans->slug]
                                : ['locale' => $this->locale, 'slug' => $trans->slug]
                        ),
                        'offers' => [
                            '@type' => 'Offer',
                            'price' => $tour->base_price_usd,
                            'priceCurrency' => 'USD'
                        ]
                    ]
                ];
            }

            $schema['itemListElement'] = $itemListElement;
            $schema['numberOfItems'] = count($itemListElement);
        }

        if ($this->json_ld) {
            $custom = is_string($this->json_ld) ? json_decode($this->json_ld, true) : $this->json_ld;
            if (is_array($custom)) {
                $schema = array_merge($schema, $custom);
            }
        }

        return $schema;
    }
}
