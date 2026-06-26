<?php

namespace App\Filament\Resources\FacilityHolidays;

use App\Filament\Resources\FacilityHolidays\Pages\CreateFacilityHoliday;
use App\Filament\Resources\FacilityHolidays\Pages\EditFacilityHoliday;
use App\Filament\Resources\FacilityHolidays\Pages\ListFacilityHolidays;
use App\Filament\Resources\FacilityHolidays\Schemas\FacilityHolidayForm;
use App\Filament\Resources\FacilityHolidays\Tables\FacilityHolidaysTable;
use App\Models\FacilityHoliday;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FacilityHolidayResource extends Resource
{
    protected static ?string $model = FacilityHoliday::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'reason';

    public static function form(Schema $schema): Schema
    {
        return FacilityHolidayForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FacilityHolidaysTable::configure($table);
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
            'index' => ListFacilityHolidays::route('/'),
            'create' => CreateFacilityHoliday::route('/create'),
            'edit' => EditFacilityHoliday::route('/{record}/edit'),
        ];
    }
}
