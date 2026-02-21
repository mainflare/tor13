<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TourCategoryResource\Pages;
use App\Models\TourCategory;
use App\Models\Media;
use App\Models\Mediaable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Hidden;
use Filament\Tables;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Support\Facades\Storage;
class TourCategoryResource extends Resource
{
    protected static ?string $model = TourCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    public static function getNavigationLabel(): string
    {
        return __('app.tour_categories');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('app.tourss');
    }

    public static function getTitle(): string
    {
        return __('app.tour_categories');
    }

    public static function getModelLabel(): string
    {
        return __('app.tour_category');
    }

    public static function getPluralModelLabel(): string
    {
        return __('app.tour_categories');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('parent_id')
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
                    ->placeholder(__('app.select_parent_category'))
                    ->label(__('app.parent_category')),
                TextInput::make('position')
                    ->label(__('app.position'))
                    ->numeric()
                    ->default(0),
                FileUpload::make('images')
                    ->label(__('app.images'))
                    ->multiple()
                    ->image()
                    ->reorderable()
                    ->directory('tour-categories')
                    ->disk('public')
                    ->imageEditor()
                    ->maxFiles(10)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->dehydrated(false),
                Forms\Components\Repeater::make('translations')
                    ->relationship()
                    ->label(__('app.translations'))
                    ->schema([
                        TextInput::make('locale')
                            ->label(__('app.locale'))
                            ->required(),
                        TextInput::make('name')
                            ->label(__('app.name'))
                            ->required(),
                        TextInput::make('slug')
                            ->label(__('app.slug'))
                            ->required(),
                        Forms\Components\Textarea::make('description')
                            ->label(__('app.description'))
                            ->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('image')
                    ->label(__('app.image'))
                    ->getStateUsing(function ($record) {
                        $firstImage = $record->media()->where('collection_name', 'images')->first();
                        return $firstImage ? asset('storage/' . $firstImage->path) : null;
                    })
                    ->size(60)
                    ->defaultImageUrl(asset('images/placeholder.jpg'))
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label(__('app.name'))
                    ->getStateUsing(function ($record) {
                        $translation = $record->translations()->where('locale', app()->getLocale())->first();
                        return $translation?->name ?? $record->translations()->first()?->name ?? '-';
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('parent_name')
                    ->label(__('app.parent'))
                    ->getStateUsing(function ($record) {
                        if (!$record->parent)
                            return '-';
                        $translation = $record->parent->translations()->where('locale', app()->getLocale())->first();
                        return $translation?->name ?? $record->parent->translations()->first()?->name ?? '-';
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('images_count')
                    ->label(__('app.images'))
                    ->getStateUsing(function ($record) {
                        return $record->media()->where('collection_name', 'images')->count();
                    })
                    ->badge()
                    ->color('success'),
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
                Tables\Filters\SelectFilter::make('parent')
                    ->relationship('parent', 'id'),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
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
            'index' => Pages\ListTourCategories::route('/'),
            'create' => Pages\CreateTourCategory::route('/create'),
            'edit' => Pages\EditTourCategory::route('/{record}/edit'),
        ];
    }
}
