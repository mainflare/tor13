<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DestinationResource\Pages;
use App\Models\Destination;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Tables;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
class DestinationResource extends Resource
{
    protected static ?string $model = Destination::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    public static function getNavigationLabel(): string
    {
        return __('app.destinations');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('app.geography');
    }

    public static function getTitle(): string
    {
        return __('app.destinations');
    }

    public static function getModelLabel(): string
    {
        return __('app.destination');
    }

    public static function getPluralModelLabel(): string
    {
        return __('app.destinations');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('country_id')
                    ->options(function () {
                        return \App\Models\Country::where('active', 1)
                            ->get()
                            ->mapWithKeys(function ($country) {
                                $countries = include base_path('countries.php');
                                $countryData = collect($countries)->firstWhere('code', $country->country_code);
                                return [$country->id => $countryData['name'] ?? $country->display_name];
                            })
                            ->toArray();
                    })
                    ->label(__('app.country'))
                    ->searchable()
                    ->required(),
                Toggle::make('featured')
                    ->label(__('app.featured'))
                    ->default(false),
                TextInput::make('position')
                    ->label(__('app.position'))
                    ->numeric()
                    ->default(0),

                Forms\Components\Repeater::make('translations')
                    ->relationship()
                    ->label(__('app.translations'))
                    ->schema([
                        Forms\Components\Hidden::make('locale'),
                        TextInput::make('name')
                            ->label(__('app.name'))
                            ->required(),
                        TextInput::make('slug')
                            ->label(__('app.slug'))
                            ->required(),
                        Forms\Components\Textarea::make('description')
                            ->label(__('app.description'))
                            ->rows(4),
                        TextInput::make('seo_title')
                            ->label(__('app.seo_title')),
                        Forms\Components\Textarea::make('seo_description')
                            ->label(__('app.seo_description'))
                            ->rows(3),
                    ])
                    ->default(function () {
                        $locales = \App\Models\Config::getSupportedLocales();
                        $defaultTranslations = [];

                        foreach ($locales as $locale => $config) {
                            $defaultTranslations[] = [
                                'locale' => $locale,
                                'name' => '',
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

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable(),
                Tables\Columns\TextColumn::make('country.display_name')
                    ->label(__('app.country'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('translations.name')
                    ->label(__('app.name'))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\IconColumn::make('featured')
                    ->label(__('app.featured'))
                    ->boolean(),
                Tables\Columns\TextColumn::make('position')
                    ->label(__('app.position'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('featured'),
                Tables\Filters\SelectFilter::make('country_id')
                    ->options(function () {
                        return \App\Models\Country::where('active', 1)
                            ->get()
                            ->mapWithKeys(function ($country) {
                                $countries = include base_path('countries.php');
                                $countryData = collect($countries)->firstWhere('code', $country->country_code);
                                return [$country->id => $countryData['name'] ?? $country->display_name];
                            })
                            ->toArray();
                    })
                    ->label(__('app.country')),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->reorderable('position');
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
            'index' => Pages\ListDestinations::route('/'),
            'create' => Pages\CreateDestination::route('/create'),
            'view' => Pages\ViewDestination::route('/{record}'),
            'edit' => Pages\EditDestination::route('/{record}/edit'),
        ];
    }
}
