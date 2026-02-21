<?php

namespace App\Filament\Resources\PageSeos\Schemas;

use App\Models\Config;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class PageSeoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General Settings')
                    ->schema([
                        Select::make('key')
                            ->label('Page')
                            ->options([
                                'home' => 'Home Page',
                                'tours.index' => 'All Tours Page',
                                'why-us.index' => 'Why Us Page',
                                'blog.index' => 'Blog Index Page',
                                'contact.index' => 'Contact Us Page',
                                'tailor-tour.index' => 'Tailor Tour Page',
                            ])
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->searchable()
                            ->helperText('Select the page you want to configure SEO for.'),
                        Select::make('robots')
                            ->label('Robots Meta Tag')
                            ->options([
                                'index, follow' => 'Index, Follow',
                                'noindex, nofollow' => 'No Index, No Follow',
                                'index, nofollow' => 'Index, No Follow',
                                'noindex, follow' => 'No Index, Follow',
                            ])
                            ->default('index, follow')
                            ->required(),
                        Select::make('schema_type')
                            ->label('Schema Type')
                            ->options([
                                'TravelAgency' => 'Travel Agency (Organization)',
                                'WebSite' => 'WebSite',
                                'ItemList' => 'Item List (Tours)',
                                'FAQPage' => 'FAQ Page',
                                'ContactPage' => 'Contact Page',
                            ])
                            ->reactive(),
                        Toggle::make('include_featured_tours')
                            ->label('Include Featured Tours')
                            ->helperText('Automatically adds featured tours to the schema.')
                            ->visible(fn ($get) => $get('schema_type') === 'TravelAgency'),
                    ]),

                Repeater::make('translations')
                    ->relationship()
                    ->label('Translations')
                    ->schema([
                        Select::make('locale')
                            ->label('Locale')
                            ->options(function () {
                                $locales = Config::getSupportedLocales();
                                $options = [];
                                foreach ($locales as $code => $config) {
                                    $options[$code] = $config['name'] ?? $code;
                                }

                                return $options;
                            })
                            ->required()
                            ->searchable(),

                        Section::make('Meta Tags')
                            ->schema([
                                TextInput::make('title')
                                    ->label('SEO Title')
                                    ->required(),
                                Textarea::make('description')
                                    ->label('SEO Description')
                                    ->rows(3),
                                Textarea::make('keywords')
                                    ->label('SEO Keywords')
                                    ->rows(2),
                            ]),

                        Section::make('Open Graph (Social Media)')
                            ->schema([
                                TextInput::make('og_title')
                                    ->label('OG Title')
                                    ->placeholder('Defaults to SEO Title if empty'),
                                Textarea::make('og_description')
                                    ->label('OG Description')
                                    ->rows(3)
                                    ->placeholder('Defaults to SEO Description if empty'),
                                FileUpload::make('og_image')
                                    ->label('OG Image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('seo-images')
                                    ->visibility('public'),
                            ])
                            ->collapsed(),

                        Section::make('Structured Data (Schema.org)')
                            ->schema([
                                Toggle::make('disable_auto_schema')
                                    ->label('Disable Auto-Generated Schema')
                                    ->helperText('Check this to prevent automatic schema generation for this locale.')
                                    ->reactive(),
                                Textarea::make('json_ld')
                                    ->label('Custom JSON-LD')
                                    ->rows(5)
                                    ->helperText('Paste custom JSON-LD script here. It will be merged with auto-generated data.'),
                                Placeholder::make('schema_preview')
                                    ->label('Schema Preview')
                                    ->content(function ($record) {
                                        if (! $record) {
                                            return 'Save record to view preview';
                                        }

                                        // $record is PageSeoTranslation
                                        $translation = $record;

                                        // Ensure the parent relationship is set so generateSchema can access settings
                                        if (! $translation->relationLoaded('pageSeo')) {
                                            $translation->load('pageSeo');
                                        }

                                        $schema = $translation->generateSchema();
                                        if (! $schema) {
                                            return 'No schema generated';
                                        }

                                        return new HtmlString('<pre class="p-4 rounded-lg overflow-x-auto text-sm bg-gray-100 dark:bg-gray-900 text-gray-950 dark:text-white">'.json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE).'</pre>');
                                    })
                                    ->visible(fn ($get) => ! $get('disable_auto_schema')),
                            ])
                            ->collapsed(),
                    ])
                    ->defaultItems(1)
                    ->collapsible()
                    ->itemLabel(function (array $state): ?string {
                        if (isset($state['locale'])) {
                            $locales = Config::getSupportedLocales();
                            $localeName = $locales[$state['locale']]['name'] ?? $state['locale'];

                            return "{$localeName} ({$state['locale']})";
                        }

                        return null;
                    }),
            ]);
    }
}
