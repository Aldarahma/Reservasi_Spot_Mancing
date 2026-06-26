<?php

namespace App\Filament\Resources\CatchReports\Pages;

use App\Filament\Resources\CatchReports\CatchReportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCatchReports extends ListRecords
{
    protected static string $resource = CatchReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
