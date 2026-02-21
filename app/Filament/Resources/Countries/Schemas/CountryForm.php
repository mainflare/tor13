<?php

namespace App\Filament\Resources\Countries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Lang;

class CountryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('name')
                    ->label(__('app.country'))
                    ->options(self::getAllCountries())
                    ->searchable()
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn($state, callable $set) => self::autoFillCountryAttributes($state, $set)),
                TextInput::make('flag')
                    ->label(__('app.flag'))
                    ->readOnly(),
                TextInput::make('iso2')
                    ->label(__('app.iso2'))
                    ->readOnly(),
                Toggle::make('active')
                    ->required()
                    ->default(1)
                    ->label(__('app.active')),
                TextInput::make('position')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->label(__('app.position')),
            ]);
    }

    private static function getAllCountries(): array
    {
        $countries = include base_path('countries.php');
        return collect($countries)
            ->filter(fn($country) => isset($country['name'], $country['code']))
            ->pluck('name', 'code')
            ->toArray();
    }

    private static function getCountryAttributes(string $attribute): array
    {
        $countries = include base_path('countries.php');
        return collect($countries)
            ->filter(fn($country) => isset($country[$attribute], $country['code']))
            ->pluck($attribute, 'code')
            ->toArray();
    }

    private static function autoFillCountryAttributes(string $countryCode, callable $set): void
    {
        $countries = include base_path('countries.php');
        $country = collect($countries)->firstWhere('code', $countryCode);
        if ($country) {
            $set('iso2', $country['code'] ?? null);
            $set('flag', $country['flag'] ?? null);
        }
    }
}
