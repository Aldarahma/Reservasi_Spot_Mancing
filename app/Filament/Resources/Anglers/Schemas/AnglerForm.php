<?php

namespace App\Filament\Resources\Anglers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AnglerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Akun User Laravel (Opsional)')
                    ->nullable()
                    ->searchable(),
                TextInput::make('nama_lengkap')
                    ->required()
                    ->maxLength(255),
                TextInput::make('nomor_wa')
                    ->required()
                    ->tel()
                    ->unique(table: 'anglers', column: 'nomor_wa', ignoreRecord: true)
                    ->maxLength(20)
                    ->placeholder('Contoh: 08123456789'),
                Textarea::make('alamat')
                    ->nullable()
                    ->maxLength(65535),
            ]);
    }
}
