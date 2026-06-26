<?php

namespace App\Filament\Resources\TournamentTickets\Pages;

use App\Filament\Resources\TournamentTickets\TournamentTicketResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTournamentTicket extends CreateRecord
{
    protected static string $resource = TournamentTicketResource::class;
}
