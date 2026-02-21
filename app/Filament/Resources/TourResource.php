<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TourResource\Pages;
use App\Filament\Resources\TourResource\RelationManagers;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourCategory;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;

class TourResource extends Resource
{
    protected static ?string $model = Tour::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    public static function getNavigationLabel(): string
    {
        return __('app.tourss');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('app.tourss');
    }

    public static function getTitle(): string
    {
        return __('app.tourss');
    }

    public static function getModelLabel(): string
    {
        return __('app.tour');
    }

    public static function getPluralModelLabel(): string
    {
        return __('app.tourss');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('destination_id')
                    ->options(function () {
                        return Destination::with('translations')
                            ->get()
                            ->mapWithKeys(function ($destination) {
                                $translation = $destination->translations()->where('locale', app()->getLocale())->first();
                                $name = $translation?->name ?? $destination->translations()->first()?->name ?? "Destination #{$destination->id}";

                                return [$destination->id => $name];
                            });
                    })
                    ->searchable()
                    ->placeholder(__('app.select_destination'))
                    ->label(__('app.destination'))
                    ->required()
                    ->columnSpan(1),
                Select::make('category_id')
                    ->options(function () {
                        return TourCategory::with('translations')
                            ->get()
                            ->mapWithKeys(function ($category) {
                                $translation = $category->translations()->where('locale', app()->getLocale())->first();
                                $name = $translation?->name ?? $category->translations()->first()?->name ?? "Category #{$category->id}";

                                return [$category->id => $name];
                            });
                    })
                    ->searchable()
                    ->placeholder(__('app.select_category'))
                    ->label(__('app.category'))
                    ->required()
                    ->columnSpan(1),
                TextInput::make('base_price_usd')
                    ->label(__('app.base_price'))
                    ->numeric()
                    ->prefix('$')
                    ->required()
                    ->columnSpan(1),
                TextInput::make('duration_days')
                    ->label(__('app.duration'))
                    ->numeric()
                    ->suffix('days')
                    ->required()
                    ->columnSpan(1),
                TextInput::make('min_group_size')
                    ->label(__('app.min_group_size'))
                    ->numeric()
                    ->required()
                    ->columnSpan(1),
                TextInput::make('max_group_size')
                    ->label(__('app.max_group_size'))
                    ->numeric()
                    ->required()
                    ->columnSpan(1),
                Select::make('status')
                    ->label(__('app.status'))
                    ->options([
                        'draft' => __('app.draft'),
                        'published' => __('app.published'),
                        'archived' => __('app.archived'),
                    ])
                    ->required()
                    ->columnSpan(1),
                Toggle::make('featured')
                    ->label(__('app.featured'))
                    ->default(false)
                    ->columnSpan(1),
                TextInput::make('avg_rating')
                    ->label(__('app.average_rating'))
                    ->numeric()
                    ->step(0.1)
                    ->minValue(0)
                    ->maxValue(5)
                    ->columnSpan(1),
                TextInput::make('review_count')
                    ->label(__('app.review_count'))
                    ->numeric()
                    ->columnSpan(1),
                Select::make('tags')
                    ->relationship('tags', 'slug')
                    ->label(__('app.tags'))
                    ->multiple()
                    ->preload()
                    ->columnSpan(2),
                FileUpload::make('images')
                    ->label(__('app.images'))
                    ->multiple()
                    ->image()
                    ->reorderable()
                    ->directory('tours')
                    ->disk('public')
                    ->imageEditor()
                    ->maxFiles(10)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->dehydrated(false)
                    ->columnSpan(2),
                Forms\Components\Repeater::make('translations')
                    ->relationship()
                    ->label(__('app.translations'))
                    ->schema([
                        Forms\Components\Hidden::make('locale'),
                        TextInput::make('title')
                            ->label(__('app.title'))
                            ->required(),
                        TextInput::make('slug')
                            ->label(__('app.slug'))
                            ->required(),
                        Forms\Components\Textarea::make('short_description')
                            ->label(__('app.short_description'))
                            ->rows(3),
                        Forms\Components\RichEditor::make('long_description')
                            ->label(__('app.long_description'))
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
                        Forms\Components\RichEditor::make('itinerary')
                            ->label(__('app.itinerary'))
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
                        Forms\Components\Repeater::make('highlights')
                            ->label(__('app.highlights'))
                            ->schema([
                                Forms\Components\TextInput::make('item')
                                    ->label(__('app.highlight_item'))
                                    ->required()
                                    ->columnSpan(2),
                                Forms\Components\Toggle::make('excluded')
                                    ->label(__('app.excluded'))
                                    ->helperText(__('app.mark_as_excluded_item'))
                                    ->default(false)
                                    ->inline(false)
                                    ->columnSpan(1),
                            ])
                            ->columns(3)
                            ->addActionLabel(__('app.add_highlight'))
                            ->defaultItems(1)
                            ->collapsible()
                            ->itemLabel(
                                fn (array $state): ?string => ($state['excluded'] ?? false)
                                ? '❌ '.($state['item'] ?? 'Excluded Item')
                                : '✓ '.($state['item'] ?? 'Included Item')
                            ),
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
                                'title' => '',
                                'slug' => '',
                                'short_description' => '',
                                'long_description' => '',
                                'itinerary' => '',
                                'highlights' => [],
                                'seo_title' => '',
                                'seo_description' => '',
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
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable(),
                Tables\Columns\TextColumn::make('translations.title')
                    ->label(__('app.title'))
                    ->getStateUsing(function (Tour $record) {
                        return $record->translations()->where('locale', 'en')->first()?->title;
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('destination.translations.name')
                    ->label(__('app.destination'))
                    ->searchable(),

                Tables\Columns\TextColumn::make('category.translations.name')
                    ->label(__('app.category'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('base_price_usd')
                    ->label(__('app.base_price'))
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('duration_days')
                    ->label(__('app.duration'))
                    ->suffix(' days')
                    ->sortable(),
                Tables\Columns\IconColumn::make('featured')
                    ->label(__('app.featured'))
                    ->boolean(),
                Tables\Columns\TextColumn::make('status')
                    ->label(__('app.status'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'published' => 'success',
                        'archived' => 'danger',
                    }),
                Tables\Columns\TextColumn::make('avg_rating')
                    ->label(__('app.rating'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => __('app.draft'),
                        'published' => __('app.published'),
                        'archived' => __('app.archived'),
                    ]),
                Tables\Filters\TernaryFilter::make('featured'),
                Tables\Filters\SelectFilter::make('destination')
                    ->relationship('destination', 'id'),
            ])
            ->actions([
                Action::make('open')
                    ->label(__('app.open'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(function (Tour $record) {
                        $slug = $record->translations()->where('locale', 'en')->first()?->slug;

                        return $slug ? route('tours.show', ['locale' => 'en', 'slug' => $slug]) : null;
                    })
                    ->openUrlInNewTab()
                    ->visible(fn (Tour $record) => $record->translations()->where('locale', 'en')->exists()),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\TranslationsRelationManager::class,
            RelationManagers\ItinerariesRelationManager::class,
            RelationManagers\ExtrasRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTours::route('/'),
            'create' => Pages\CreateTour::route('/create'),
            'view' => Pages\ViewTour::route('/{record}'),
            'edit' => Pages\EditTour::route('/{record}/edit'),
        ];
    }
}
