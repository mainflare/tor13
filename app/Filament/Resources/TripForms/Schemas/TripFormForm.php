<?php

namespace App\Filament\Resources\TripForms\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TripFormForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('tour_id')
                    ->required()
                    ->numeric(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('nationality')
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                TextInput::make('noOfAdults')
                    ->required()
                    ->numeric()
                    ->default(1),
                TextInput::make('noOfChildren')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('noOfInfants')
                    ->required()
                    ->numeric()
                    ->default(0),
                Textarea::make('message')
                    ->columnSpanFull(),
            ]);
    }
}
