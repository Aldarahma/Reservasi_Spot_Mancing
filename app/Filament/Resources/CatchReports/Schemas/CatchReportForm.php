<?php

namespace App\Filament\Resources\CatchReports\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CatchReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('reservation_id')
                    ->required()
                    ->numeric(),
                Textarea::make('ikan_tangkapan')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('total_berat_kg')
                    ->required()
                    ->numeric(),
                TextInput::make('jenis_umpan'),
                Select::make('kondisi_air')
                    ->options(['pasang' => 'Pasang', 'surut' => 'Surut', 'jernih' => 'Jernih', 'keruh' => 'Keruh']),
                Textarea::make('catatan_tambahan')
                    ->columnSpanFull(),
            ]);
    }
}
