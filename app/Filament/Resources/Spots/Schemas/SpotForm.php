<?php

namespace App\Filament\Resources\Spots\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SpotForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_lapak')
                    ->required()
                    ->maxLength(255),
                Textarea::make('deskripsi')
                    ->nullable()
                    ->maxLength(65535),
                TextInput::make('kapasitas_maksimal')
                    ->required()
                    ->numeric()
                    ->default(1)
                    ->minValue(1),
                TextInput::make('harga_dasar_per_orang')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->minValue(0),
                Select::make('status')
                    ->options([
                        'tersedia' => 'Tersedia',
                        'perbaikan' => 'Perbaikan (Maintenance)',
                    ])
                    ->default('tersedia')
                    ->required(),
                FileUpload::make('foto_lapak')
                    ->image()
                    ->directory('spots')
                    ->nullable(),
            ]);
    }
}
