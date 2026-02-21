<?php

namespace App\Filament\Resources\Testmonials\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestmonialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('user_image')
                    ->label('User Image')
                    ->disk('public')
                    ->getStateUsing(function ($record) {
                        $media = $record->media()->first();
                        return $media ? $media->path : null;
                    })
                    ->defaultImageUrl(asset('images/person.jpg'))
                    ->circular()
                    ->size(50),
                TextColumn::make('user_name')
                    ->searchable(),
                TextColumn::make('rating')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('origin')
                    ->searchable(),
                TextColumn::make('locale')
                    ->searchable(),

                TextColumn::make('message')
                    ->limit(50)
                    ->wrap()

                    ->label('Message'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
