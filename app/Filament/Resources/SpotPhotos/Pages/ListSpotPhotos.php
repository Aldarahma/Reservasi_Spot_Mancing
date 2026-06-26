<?php

namespace App\Filament\Resources\SpotPhotos\Pages;

use App\Filament\Resources\SpotPhotos\SpotPhotoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSpotPhotos extends ListRecords
{
    protected static string $resource = SpotPhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
