<?php

namespace App\Filament\Resources\Anglers\Pages;

use App\Filament\Resources\Anglers\AnglerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAnglers extends ListRecords
{
    protected static string $resource = AnglerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
