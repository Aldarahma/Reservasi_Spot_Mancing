<?php

namespace App\Filament\Resources\CatchReports\Pages;

use App\Filament\Resources\CatchReports\CatchReportResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCatchReport extends EditRecord
{
    protected static string $resource = CatchReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
