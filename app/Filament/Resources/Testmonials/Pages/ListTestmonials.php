<?php

namespace App\Filament\Resources\Testmonials\Pages;

use App\Filament\Resources\Testmonials\TestmonialResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTestmonials extends ListRecords
{
    protected static string $resource = TestmonialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
