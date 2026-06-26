<?php

namespace App\Filament\Resources\Tournaments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TournamentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('spot_id')
                    ->required()
                    ->numeric(),
                DatePicker::make('event_date')
                    ->required(),
                TextInput::make('ticket_price')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->prefix('$'),
                TextInput::make('max_participants')
                    ->required()
                    ->numeric()
                    ->default(50),
                Select::make('status')
                    ->options(['Upcoming' => 'Upcoming', 'Ongoing' => 'Ongoing', 'Completed' => 'Completed'])
                    ->default('Upcoming')
                    ->required(),
            ]);
    }
}
