<?php

namespace App\Filament\Resources\ContactForms\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Schema;

class ContactFormInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('nationality'),
                TextEntry::make('phone'),
                TextEntry::make('arrival_date')
                    ->label('Arrival Date')
                    ->date(),
                TextEntry::make('departure_date')
                    ->label('Departure Date')
                    ->date(),
                TextEntry::make('noOfAdults')
                    ->label('Number of Adults'),
                TextEntry::make('noOfChildren')
                    ->label('Number of Children'),
                TextEntry::make('noOfInfants')
                    ->label('Number of Infants'),
                TextEntry::make('destination'),
                IconEntry::make('flight_offer')
                    ->label('Flight Offer Requested')
                    ->boolean(),
                TextEntry::make('message')
                    ->label('Tour Requirements')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
