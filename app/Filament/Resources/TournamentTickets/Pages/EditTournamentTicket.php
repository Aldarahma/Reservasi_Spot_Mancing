<?php

namespace App\Filament\Resources\TournamentTickets\Pages;

use App\Filament\Resources\TournamentTickets\TournamentTicketResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTournamentTicket extends EditRecord
{
    protected static string $resource = TournamentTicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
