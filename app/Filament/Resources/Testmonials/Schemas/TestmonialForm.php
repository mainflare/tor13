<?php

namespace App\Filament\Resources\Testmonials\Schemas;

use App\Models\Config;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TestmonialForm
{
    public static function configure(Schema $schema): Schema
    {
        $locales = Config::getSupportedLocales();

        return $schema
            ->components([
                TextInput::make('user_name')
                    ->required(),
                FileUpload::make('user_image')
                    ->label('User Image')
                    ->image()
                    ->disk('public')
                    ->directory('testimonials/users')
                    ->maxSize(2048)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->imageEditor()
                    ->imageEditorAspectRatios([
                        '1:1',
                    ])
                    ->columnSpanFull(),
                Textarea::make('message')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('rating')
                    ->required()
                    ->numeric()
                    ->maxValue(5)
                    ->default(5),
                TextInput::make('origin')
                    ->required(),
                Select::make('locale')
                    ->options(collect($locales)->mapWithKeys(function ($locale, $key) {
                        return [$key => $locale['name']];
                    }))
                    ->searchable()
                    ->placeholder('Select a locale'),
            ]);
    }
}
