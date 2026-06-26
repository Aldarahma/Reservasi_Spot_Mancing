<?php

namespace App\Filament\Resources\SpotPhotos\Pages;

use App\Filament\Resources\SpotPhotos\SpotPhotoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSpotPhoto extends EditRecord
{
    protected static string $resource = SpotPhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
