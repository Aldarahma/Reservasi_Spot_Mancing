<?php

namespace App\Filament\Resources\FacilityHolidays\Pages;

use App\Filament\Resources\FacilityHolidays\FacilityHolidayResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFacilityHolidays extends ListRecords
{
    protected static string $resource = FacilityHolidayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
