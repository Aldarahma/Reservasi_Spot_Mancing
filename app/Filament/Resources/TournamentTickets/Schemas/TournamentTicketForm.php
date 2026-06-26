<?php

namespace App\Filament\Resources\TournamentTickets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TournamentTicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('tournament_id')
                    ->required()
                    ->numeric(),
                TextInput::make('angler_id')
                    ->required()
                    ->numeric(),
                Select::make('payment_status')
                    ->options(['Pending' => 'Pending', 'Paid' => 'Paid'])
                    ->default('Pending')
                    ->required(),
                TextInput::make('ticket_code')
                    ->required(),
            ]);
    }
}
