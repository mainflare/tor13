<?php

namespace App\Filament\Resources\ContactForms\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ContactFormForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('nationality')
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->tel()
                    ->required()
                    ->maxLength(20),
                DatePicker::make('arrival_date')
                    ->label('Arrival Date'),
                DatePicker::make('departure_date')
                    ->label('Departure Date'),
                TextInput::make('noOfAdults')
                    ->label('Number of Adults')
                    ->required()
                    ->numeric()
                    ->default(2),
                TextInput::make('noOfChildren')
                    ->label('Number of Children')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('noOfInfants')
                    ->label('Number of Infants')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('destination')
                    ->options([
                        'egypt' => 'Egypt',
                        'jordan' => 'Jordan',
                        'dubai' => 'Dubai',
                        'oman' => 'Oman',
                        'morocco' => 'Morocco',
                        'turkey' => 'Turkey',
                        'safari' => 'African Safari',
                        'india' => 'India',
                        'saudi' => 'Saudi Arabia',
                        'greece' => 'Greece',
                        'peru' => 'Peru',
                    ]),
                Toggle::make('flight_offer')
                    ->label('Flight Offer Requested'),
                Textarea::make('message')
                    ->label('Tour Requirements')
                    ->columnSpanFull()
                    ->rows(4),
            ]);
    }
}
