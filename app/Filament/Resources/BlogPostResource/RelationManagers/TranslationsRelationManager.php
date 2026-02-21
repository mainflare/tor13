<?php

namespace App\Filament\Resources\BlogPostResource\RelationManagers;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;

class TranslationsRelationManager extends RelationManager
{
    protected static string $relationship = 'translations';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                Forms\Components\TextInput::make('title')
                    ->label(__('app.title'))
                    ->required()
                    ->maxLength(255)
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, $get) {
                        if (!$get('slug')) {
                            $set('slug', \Illuminate\Support\Str::slug($state));
                        }
                    }),
                Forms\Components\TextInput::make('slug')
                    ->label(__('app.slug'))
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('excerpt')
                    ->label(__('app.excerpt'))
                    ->rows(3)
                    ->maxLength(1024),
                Forms\Components\RichEditor::make('content')
                    ->label(__('app.content'))
                    ->placeholder(__('Enter the blog post content...'))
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
                Forms\Components\TextInput::make('seo_title')
                    ->label(__('app.seo_title'))
                    ->maxLength(255),
                Forms\Components\Textarea::make('seo_description')
                    ->label(__('app.seo_description'))
                    ->rows(3)
                    ->maxLength(512),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                Tables\Columns\TextColumn::make('locale')
                    ->label(__('app.locale'))
                    ->badge()
                    ->formatStateUsing(function (string $state): string {
                        $locales = \App\Models\Config::getSupportedLocales();
                        return $locales[$state]['name'] ?? $state;
                    }),
                Tables\Columns\TextColumn::make('title')
                    ->label(__('app.title'))
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('slug')
                    ->label(__('app.slug'))
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
