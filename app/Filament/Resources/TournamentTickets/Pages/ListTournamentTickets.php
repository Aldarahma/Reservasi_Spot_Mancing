<?php

namespace App\Filament\Resources\TournamentTickets\Pages;

use App\Filament\Resources\TournamentTickets\TournamentTicketResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTournamentTickets extends ListRecords
{
    protected static string $resource = TournamentTicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
