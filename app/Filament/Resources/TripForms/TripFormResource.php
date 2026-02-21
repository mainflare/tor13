<?php

namespace App\Filament\Resources\TripForms;

use App\Filament\Resources\TripForms\Pages\CreateTripForm;
use App\Filament\Resources\TripForms\Pages\EditTripForm;
use App\Filament\Resources\TripForms\Pages\ListTripForms;
use App\Filament\Resources\TripForms\Pages\ViewTripForm;
use App\Filament\Resources\TripForms\Schemas\TripFormForm;
use App\Filament\Resources\TripForms\Schemas\TripFormInfolist;
use App\Filament\Resources\TripForms\Tables\TripFormsTable;
use App\Models\TripForm;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TripFormResource extends Resource
{
    protected static ?string $model = TripForm::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return TripFormForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TripFormInfolist::configure($schema);
    }

    public static function getNavigationLabel(): string
    {
        return __('app.trip_forms');
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Inquiries';
    }

    public static function getTitle(): string
    {
        return __('app.trip_forms');
    }

    public static function getModelLabel(): string
    {
        return __('app.trip_form');
    }

    public static function getPluralModelLabel(): string
    {
        return __('app.trip_forms');
    }
    public static function table(Table $table): Table
    {
        return TripFormsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTripForms::route('/'),
            'create' => CreateTripForm::route('/create'),
            'view' => ViewTripForm::route('/{record}'),
            'edit' => EditTripForm::route('/{record}/edit'),
        ];
    }
}
