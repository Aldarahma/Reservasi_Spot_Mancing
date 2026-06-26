<?php

namespace App\Filament\Resources\Anglers;

use App\Filament\Resources\Anglers\Pages\CreateAngler;
use App\Filament\Resources\Anglers\Pages\EditAngler;
use App\Filament\Resources\Anglers\Pages\ListAnglers;
use App\Filament\Resources\Anglers\Schemas\AnglerForm;
use App\Filament\Resources\Anglers\Tables\AnglersTable;
use App\Models\Angler;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AnglerResource extends Resource
{
    protected static ?string $model = Angler::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUser;

    protected static ?string $recordTitleAttribute = 'nama_lengkap';

    public static function form(Schema $schema): Schema
    {
        return AnglerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AnglersTable::configure($table);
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
            'index' => ListAnglers::route('/'),
            'create' => CreateAngler::route('/create'),
            'edit' => EditAngler::route('/{record}/edit'),
        ];
    }
}
