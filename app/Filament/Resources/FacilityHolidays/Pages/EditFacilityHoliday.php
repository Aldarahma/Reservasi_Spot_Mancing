<?php

namespace App\Filament\Resources\FacilityHolidays\Pages;

use App\Filament\Resources\FacilityHolidays\FacilityHolidayResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFacilityHoliday extends EditRecord
{
    protected static string $resource = FacilityHolidayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
