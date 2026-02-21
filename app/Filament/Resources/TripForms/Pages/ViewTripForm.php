<?php

namespace App\Filament\Resources\TripForms\Pages;

use App\Filament\Resources\TripForms\TripFormResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTripForm extends ViewRecord
{
    protected static string $resource = TripFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
