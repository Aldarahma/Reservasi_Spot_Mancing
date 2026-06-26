<?php

namespace App\Filament\Resources\TournamentTickets;

use App\Filament\Resources\TournamentTickets\Pages\CreateTournamentTicket;
use App\Filament\Resources\TournamentTickets\Pages\EditTournamentTicket;
use App\Filament\Resources\TournamentTickets\Pages\ListTournamentTickets;
use App\Filament\Resources\TournamentTickets\Schemas\TournamentTicketForm;
use App\Filament\Resources\TournamentTickets\Tables\TournamentTicketsTable;
use App\Models\TournamentTicket;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TournamentTicketResource extends Resource
{
    protected static ?string $model = TournamentTicket::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return TournamentTicketForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TournamentTicketsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTournamentTickets::route('/'),
            'create' => CreateTournamentTicket::route('/create'),
            'edit' => EditTournamentTicket::route('/{record}/edit'),
        ];
    }
}
