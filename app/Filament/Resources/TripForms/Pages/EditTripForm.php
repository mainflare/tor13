<?php

namespace App\Filament\Resources\TripForms\Pages;

use App\Filament\Resources\TripForms\TripFormResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTripForm extends EditRecord
{
    protected static string $resource = TripFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
