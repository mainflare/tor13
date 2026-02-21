<?php

namespace App\Filament\Resources\TripForms\Pages;

use App\Filament\Resources\TripForms\TripFormResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTripForms extends ListRecords
{
    protected static string $resource = TripFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
