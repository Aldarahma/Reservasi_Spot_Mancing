<?php

namespace App\Filament\Resources\FacilityHolidays\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FacilityHolidayForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('holiday_date')
                    ->required(),
                TextInput::make('reason'),
            ]);
    }
}
