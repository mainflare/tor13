<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogPostResource\Pages;
use App\Filament\Resources\BlogPostResource\RelationManagers;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class BlogPostResource extends Resource
{
    protected static ?string $model = BlogPost::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    public static function getNavigationLabel(): string
    {
        return __('app.blog_posts');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('app.blog');
    }

    public static function getTitle(): string
    {
        return __('app.blog_posts');
    }

    public static function getModelLabel(): string
    {
        return __('app.blog_post');
    }

    public static function getPluralModelLabel(): string
    {
        return __('app.blog_posts');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label(__('app.category'))
                    ->options(function () {
                        return BlogCategory::with('translations')->get()->pluck('translations.0.name', 'id');
                    })
                    ->searchable()
                    ->placeholder(__('app.select_category'))
                    ->nullable(),
                Select::make('author_id')
                    ->label(__('app.author'))
                    ->options(function () {
                        return User::all()->pluck('name', 'id');
                    })
                    ->searchable()
                    ->placeholder(__('app.select_author'))
                    ->nullable(),
                Select::make('status')
                    ->label(__('app.status'))
                    ->options([
                        'draft' => __('app.draft'),
                        'published' => __('app.published'),
                        'archived' => __('app.archived'),
                    ])
                    ->required()
                    ->default('draft'),
                DateTimePicker::make('published_at')
                    ->label(__('app.published_at'))
                    ->nullable(),
                Forms\Components\FileUpload::make('images')
                    ->label(__('app.images'))
                    ->multiple()
                    ->maxFiles(5)
                    ->image()
                    ->disk('public')
                    ->directory('blog/images')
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
                        TextInput::make('title')
                            ->label(__('app.title'))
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
                        Forms\Components\Textarea::make('excerpt')
                            ->label(__('app.excerpt'))
                            ->rows(3)
                            ->maxLength(1024),
                        Forms\Components\RichEditor::make('content')
                            ->label(__('app.content'))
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
                            ->label(__('app.seo_title'))
                            ->maxLength(255),
                        Forms\Components\Textarea::make('seo_description')
                            ->label(__('app.seo_description'))
                            ->rows(3)
                            ->maxLength(512),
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
                Tables\Columns\TextColumn::make('translations.title')
                    ->label(__('app.title'))
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('category.translations.name')
                    ->label(__('app.category'))
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('author.name')
                    ->label(__('app.author'))
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->label(__('app.status'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'draft' => 'gray',
                        'published' => 'success',
                        'archived' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('published_at')
                    ->label(__('app.published_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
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
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => __('app.draft'),
                        'published' => __('app.published'),
                        'archived' => __('app.archived'),
                    ]),
                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'id'),
                Tables\Filters\SelectFilter::make('author')
                    ->relationship('author', 'name'),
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
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListBlogPosts::route('/'),
            'create' => Pages\CreateBlogPost::route('/create'),
            'view' => Pages\ViewBlogPost::route('/{record}'),
            'edit' => Pages\EditBlogPost::route('/{record}/edit'),
        ];
    }
}
