<?php

namespace App\Filament\Resources\Configs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ConfigForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('locale')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(10)
                    ->label('Locale Code'),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Display Name'),
                Select::make('direction')
                    ->options([
                        'ltr' => 'Left to Right',
                        'rtl' => 'Right to Left',
                    ])
                    ->required()
                    ->label('Text Direction'),
                TextInput::make('flag')
                    ->required()
                    ->maxLength(10)
                    ->label('Flag Emoji'),
            ]);
    }
}
