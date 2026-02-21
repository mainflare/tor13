<?php

namespace App\Filament\Resources\Testmonials;

use App\Filament\Resources\Testmonials\Pages\CreateTestmonial;
use App\Filament\Resources\Testmonials\Pages\EditTestmonial;
use App\Filament\Resources\Testmonials\Pages\ListTestmonials;
use App\Filament\Resources\Testmonials\Schemas\TestmonialForm;
use App\Filament\Resources\Testmonials\Tables\TestmonialsTable;
use App\Models\Testmonial;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TestmonialResource extends Resource
{
    protected static ?string $model = Testmonial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Testmonial';

    public static function form(Schema $schema): Schema
    {
        return TestmonialForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TestmonialsTable::configure($table);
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
            'index' => ListTestmonials::route('/'),
            'create' => CreateTestmonial::route('/create'),
            'edit' => EditTestmonial::route('/{record}/edit'),
        ];
    }
}
