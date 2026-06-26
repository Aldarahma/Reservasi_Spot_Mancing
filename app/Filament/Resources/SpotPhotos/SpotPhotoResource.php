<?php

namespace App\Filament\Resources\SpotPhotos;

use App\Filament\Resources\SpotPhotos\Pages\CreateSpotPhoto;
use App\Filament\Resources\SpotPhotos\Pages\EditSpotPhoto;
use App\Filament\Resources\SpotPhotos\Pages\ListSpotPhotos;
use App\Filament\Resources\SpotPhotos\Schemas\SpotPhotoForm;
use App\Filament\Resources\SpotPhotos\Tables\SpotPhotosTable;
use App\Models\SpotPhoto;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SpotPhotoResource extends Resource
{
    protected static ?string $model = SpotPhoto::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'titletitle';

    public static function form(Schema $schema): Schema
    {
        return SpotPhotoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SpotPhotosTable::configure($table);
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
            'index' => ListSpotPhotos::route('/'),
            'create' => CreateSpotPhoto::route('/create'),
            'edit' => EditSpotPhoto::route('/{record}/edit'),
        ];
    }
}
