<?php

namespace App\Filament\Resources\CatchReports;

use App\Filament\Resources\CatchReports\Pages\CreateCatchReport;
use App\Filament\Resources\CatchReports\Pages\EditCatchReport;
use App\Filament\Resources\CatchReports\Pages\ListCatchReports;
use App\Filament\Resources\CatchReports\Schemas\CatchReportForm;
use App\Filament\Resources\CatchReports\Tables\CatchReportsTable;
use App\Models\CatchReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CatchReportResource extends Resource
{
    protected static ?string $model = CatchReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CatchReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CatchReportsTable::configure($table);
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
            'index' => ListCatchReports::route('/'),
            'create' => CreateCatchReport::route('/create'),
            'edit' => EditCatchReport::route('/{record}/edit'),
        ];
    }
}
