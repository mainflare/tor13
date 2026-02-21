<?php

namespace App\Filament\Resources\Countries;

use App\Filament\Resources\Countries\Pages\CreateCountry;
use App\Filament\Resources\Countries\Pages\EditCountry;
use App\Filament\Resources\Countries\Pages\ListCountries;
use App\Filament\Resources\Countries\Schemas\CountryForm;
use App\Filament\Resources\Countries\Tables\CountriesTable;
use App\Models\Country;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
class CountryResource extends Resource
{
    protected static ?string $model = Country::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getNavigationLabel(): string
    {
        return __('app.countries');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('app.countries');
    }

    public static function getTitle(): string
    {
        return __('app.countries');
    }

    public static function getModelLabel(): string
    {
        return __('app.country');
    }

    public static function getPluralModelLabel(): string
    {
        return __('app.countries');
    }
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('country_code')
                    ->label(__('app.country'))
                    ->options(self::getAllCountries())
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $countries = include base_path('countries.php');
                        $country = collect($countries)->firstWhere('code', $state);
                        if ($country) {
                            $set('iso2', $country['code'] ?? null);
                            $set('flag', $country['flag'] ?? null);
                        } else {
                            $set('iso2', null);
                            $set('flag', null);
                        }
                    }),
                TextInput::make('flag')
                    ->label(__('app.flag'))
                    ->required()
                    ->readOnly(),
                TextInput::make('iso2')
                    ->label(__('app.iso2'))
                    ->required()
                    ->readOnly(),
                Toggle::make('active')
                    ->required()
                    ->default(1)
                    ->label(__('app.active')),
                TextInput::make('position')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->label(__('app.position')),
                Forms\Components\FileUpload::make('images')
                    ->label(__('app.images'))
                    ->multiple()
                    ->required()
                    ->minFiles(1)
                    ->maxFiles(2)
                    ->image()
                    ->disk('public')
                    ->directory('countries/images')
                    ->enableReordering(),
                Forms\Components\Repeater::make('translations')
                    ->relationship()
                    ->label(__('app.translations'))
                    ->schema([
                        Forms\Components\Hidden::make('locale'),
                        TextInput::make('name')
                            ->label(__('app.name'))
                            ->required(),
                        TextInput::make('title')
                            ->label(__('app.title'))
                            ->required(),
                        TextInput::make('slug')
                            ->label(__('app.slug'))
                            ->required(),
                        Forms\Components\RichEditor::make('description')
                            ->label(__('app.description'))
                            ->placeholder(__('Enter a detailed description...'))
                            ->toolbarButtons([
                                'blockquote',
                                'bold',
                                'bulletList',
                                'codeBlock',
                                'h2',
                                'h3',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'underline',
                                'undo',
                            ]),
                        TextInput::make('seo_title')
                            ->label(__('app.seo_title')),
                        Forms\Components\Textarea::make('seo_description')
                            ->label(__('app.seo_description'))
                            ->rows(3)
                            ->placeholder(__('Enter a brief SEO description...')),
                    ])
                    ->default(function () {
                        $locales = \App\Models\Config::getSupportedLocales();
                        $defaultTranslations = [];

                        foreach ($locales as $locale => $config) {
                            $defaultTranslations[] = [
                                'locale' => $locale,
                                'name' => '',
                                'title' => '',
                                'slug' => '',
                                'description' => '',
                                'seo_title' => '',
                                'seo_description' => ''
                            ];
                        }

                        return $defaultTranslations;
                    })
                    ->reorderable(false)
                    ->addable(false)
                    ->deletable(false)
                    ->columnSpanFull()
                    ->collapsible()
                    ->itemLabel(function (array $state): ?string {
                        if (isset($state['locale'])) {
                            $locales = \App\Models\Config::getSupportedLocales();
                            return $locales[$state['locale']]['name'] ?? $state['locale'];
                        }
                        return null;
                    }),

            ]);
    }

    private static function getAllCountries(): array
    {
        $countries = include base_path('countries.php');
        return collect($countries)
            ->filter(fn($country) => isset($country['name'], $country['code']))
            ->pluck('name', 'code')
            ->toArray();
    }

    private static function getCountryAttributes(string $attribute): array
    {
        $countries = include base_path('countries.php');
        return collect($countries)
            ->filter(fn($country) => isset($country[$attribute], $country['code']))
            ->pluck($attribute, 'code')
            ->toArray();
    }

    private static function autoFillCountryAttributes(?string $countryCode, callable $set): void
    {
        if (empty($countryCode)) {
            $set('iso2', null);
            $set('flag', null);
            return;
        }

        $countries = include base_path('countries.php');
        $country = collect($countries)->firstWhere('code', $countryCode);
        if ($country) {
            $set('iso2', $country['code'] ?? null);
            $set('flag', $country['flag'] ?? null);
        }
    }
    public static function table(Table $table): Table
    {
        return CountriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCountries::route('/'),
            'create' => CreateCountry::route('/create'),
            'edit' => EditCountry::route('/{record}/edit'),
        ];
    }
}
