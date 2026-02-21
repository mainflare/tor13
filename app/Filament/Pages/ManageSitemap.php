<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\SitemapIndex;
use Spatie\Sitemap\Tags\Url;
use App\Models\Config;
use App\Models\Tour;
use App\Models\BlogPost;
use Illuminate\Support\Facades\File;

class ManageSitemap extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-globe-alt';
    protected static ?string $navigationLabel = 'Sitemap';
    protected static ?string $title = 'Manage Sitemap';
    protected static ?string $slug = 'manage-sitemap';
    protected static ?int $navigationSort = 100;

    protected string $view = 'filament.pages.manage-sitemap';

    public $sitemapContent = '';
    public $lastGenerated = null;
    public $sitemapUrl = '';

    public function mount()
    {
        $this->loadSitemapInfo();
    }

    public function loadSitemapInfo()
    {
        $path = public_path('sitemap.xml');
        if (File::exists($path)) {
            // Read only the first 2000 characters to avoid loading huge files into memory for preview
            $this->sitemapContent = File::get($path);
            $this->lastGenerated = date('Y-m-d H:i:s', File::lastModified($path));
            $this->sitemapUrl = asset('sitemap.xml');
        } else {
            $this->sitemapContent = 'No sitemap generated yet.';
            $this->lastGenerated = null;
            $this->sitemapUrl = null;
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate')
                ->label('Generate Sitemap')
                ->icon('heroicon-o-arrow-path')
                ->action(function () {
                    $this->generateSitemap();
                    $this->loadSitemapInfo();
                    Notification::make()
                        ->title('Sitemap generated successfully')
                        ->success()
                        ->send();
                }),

            Action::make('download')
                ->label('Download Sitemap')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn () => $this->sitemapUrl)
                ->openUrlInNewTab()
                ->visible(fn () => !empty($this->sitemapUrl)),
        ];
    }

    protected function getLocalizedRouteName($name, $locale)
    {
        if ($locale === config('localization.default_locale', 'en')) {
            return $name;
        }
        return "localized.{$name}";
    }

    public function generateSitemap()
    {
        $sitemapIndex = SitemapIndex::create();
        $locales = array_keys(Config::getSupportedLocales());
        $defaultLocale = config('localization.default_locale', 'en');

        foreach ($locales as $locale) {
            $sitemap = Sitemap::create();
            $routeParams = $locale === $defaultLocale ? [] : ['locale' => $locale];

            // Static pages
            $this->addUrlToSitemap($sitemap, route($this->getLocalizedRouteName('home', $locale), $routeParams), 1.0);
            $this->addUrlToSitemap($sitemap, route($this->getLocalizedRouteName('tours.index', $locale), $routeParams), 0.9);
            $this->addUrlToSitemap($sitemap, route($this->getLocalizedRouteName('why-us.index', $locale), $routeParams), 0.8);
            $this->addUrlToSitemap($sitemap, route($this->getLocalizedRouteName('blog.index', $locale), $routeParams), 0.8);
            $this->addUrlToSitemap($sitemap, route($this->getLocalizedRouteName('contact.index', $locale), $routeParams), 0.8);
            $this->addUrlToSitemap($sitemap, route($this->getLocalizedRouteName('tailor-tour.index', $locale), $routeParams), 0.8);

            // Dynamic pages - Tours
            Tour::with(['translations' => function ($query) use ($locale) {
                $query->where('locale', $locale);
            }])->where('status', 'published')->chunk(100, function ($tours) use ($sitemap, $locale, $defaultLocale) {
                foreach ($tours as $tour) {
                    $translation = $tour->translations->first();
                    if ($translation && $translation->slug) {
                        $params = $locale === $defaultLocale
                            ? ['slug' => $translation->slug]
                            : ['locale' => $locale, 'slug' => $translation->slug];

                        $this->addUrlToSitemap(
                            $sitemap,
                            route($this->getLocalizedRouteName('tours.show', $locale), $params),
                            0.9,
                            $tour->updated_at
                        );
                    }
                }
            });

            // Dynamic pages - Blog Posts
            BlogPost::with(['translations' => function ($query) use ($locale) {
                $query->where('locale', $locale);
            }])->where('status', 'published')->chunk(100, function ($posts) use ($sitemap, $locale, $defaultLocale) {
                foreach ($posts as $post) {
                    $translation = $post->translations->first();
                    if ($translation && $translation->slug) {
                        $params = $locale === $defaultLocale
                            ? ['slug' => $translation->slug]
                            : ['locale' => $locale, 'slug' => $translation->slug];

                        $this->addUrlToSitemap(
                            $sitemap,
                            route($this->getLocalizedRouteName('blog.show', $locale), $params),
                            0.8,
                            $post->updated_at
                        );
                    }
                }
            });

            $filename = "sitemap-{$locale}.xml";
            $sitemap->writeToFile(public_path($filename));

            $sitemapIndex->add(asset($filename));
        }

        $sitemapIndex->writeToFile(public_path('sitemap.xml'));
    }

    protected function addUrlToSitemap($sitemap, $url, $priority, $lastModificationDate = null)
    {
        $urlTag = Url::create($url)->setPriority($priority);

        if ($lastModificationDate) {
            $urlTag->setLastModificationDate($lastModificationDate);
        }

        $sitemap->add($urlTag);
    }
}
