<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogCategoryResource\Pages;
use App\Filament\Resources\BlogCategoryResource\RelationManagers;
use App\Models\BlogCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class BlogCategoryResource extends Resource
{
    protected static ?string $model = BlogCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::PencilSquare;

    public static function getNavigationLabel(): string
    {
        return __('app.blog_categories');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('app.blog');
    }

    public static function getTitle(): string
    {
        return __('app.blog_categories');
    }

    public static function getModelLabel(): string
    {
        return __('app.blog_category');
    }

    public static function getPluralModelLabel(): string
    {
        return __('app.blog_categories');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('parent_id')
                    ->label(__('app.parent_category'))
                    ->options(function () {
                        return BlogCategory::with('translations')->get()->mapWithKeys(function ($category) {
                            $name = $category->translations->first()->name ?? "Category #{$category->id}";
                            return [$category->id => $name];
                        });
                    })
                    ->searchable()
                    ->placeholder(__('app.select_parent_category'))
                    ->nullable(),
                Select::make('type')
                    ->label(__('app.category_type'))
                    ->options(BlogCategory::getTypes())
                    ->default(BlogCategory::TYPE_GENERAL)
                    ->required(),
                TextInput::make('position')
                    ->label(__('app.position'))
                    ->numeric()
                    ->default(0)
                    ->required(),
                Forms\Components\FileUpload::make('images')
                    ->label(__('app.images'))
                    ->multiple()
                    ->maxFiles(3)
                    ->image()
                    ->disk('public')
                    ->directory('blog/categories/images')
                    ->enableReordering(),
                Forms\Components\Repeater::make('translations')
                    ->relationship()
                    ->label(__('app.translations'))
                    ->schema([
                        Forms\Components\Select::make('locale')
                            ->label(__('app.locale'))
                            ->options(function () {
                                $locales = \App\Models\Config::getSupportedLocales();
                                $options = [];
                                foreach ($locales as $code => $config) {
                                    $options[$code] = $config['name'] ?? $code;
                                }
                                return $options;
                            })
                            ->required()
                            ->searchable(),
                        TextInput::make('name')
                            ->label(__('app.name'))
                            ->required()
                            ->maxLength(255)
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, $get) {
                                if (!$get('slug')) {
                                    $set('slug', \Illuminate\Support\Str::slug($state));
                                }
                            }),
                        TextInput::make('slug')
                            ->label(__('app.slug'))
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->label(__('app.description'))
                            ->rows(3)
                            ->maxLength(1000),
                    ])
                    ->defaultItems(1)
                    ->collapsible()
                    ->itemLabel(function (array $state): ?string {
                        if (isset($state['locale'])) {
                            $locales = \App\Models\Config::getSupportedLocales();
                            $localeName = $locales[$state['locale']]['name'] ?? $state['locale'];
                            return "{$localeName} ({$state['locale']})";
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
                    ->label(__('app.id'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('translations.name')
                    ->label(__('app.name'))
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('translations.slug')
                    ->label(__('app.slug'))
                    ->searchable()
                    ->toggleable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('parent.translations.name')
                    ->label(__('app.parent_category'))
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('type')
                    ->label(__('app.category_type'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'country' => 'success',
                        'interest' => 'info',
                        'destination' => 'warning',
                        'food_culture' => 'danger',
                        'attraction' => 'primary',
                        'travel_tip' => 'secondary',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => BlogCategory::getTypes()[$state] ?? $state),
                Tables\Columns\TextColumn::make('position')
                    ->label(__('app.position'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('posts_count')
                    ->label(__('app.posts_count'))
                    ->counts('posts')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label(__('app.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('parent')
                    ->relationship('parent', 'id')
                    ->getOptionLabelFromRecordUsing(function ($record) {
                        return $record->translations->first()->name ?? "Category #{$record->id}";
                    }),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('position', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\TranslationsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlogCategories::route('/'),
            'create' => Pages\CreateBlogCategory::route('/create'),
            'view' => Pages\ViewBlogCategory::route('/{record}'),
            'edit' => Pages\EditBlogCategory::route('/{record}/edit'),
        ];
    }
}
