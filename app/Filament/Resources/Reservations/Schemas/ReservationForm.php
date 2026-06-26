<?php

namespace App\Filament\Resources\Reservations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('reservation_date')
                    ->required(),
                \Filament\Forms\Components\Select::make('fishing_session_id')
                    ->relationship('fishingSession', 'name')
                    ->required(),
                \Filament\Forms\Components\Select::make('spot_id')
                    ->relationship('spot', 'nama_lapak')
                    ->label('Lapak Pancing')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($get, $set) {
                        self::updateTotalPrice($get, $set);
                    }),
                \Filament\Forms\Components\Select::make('angler_id')
                    ->relationship('angler', 'nama_lengkap')
                    ->label('Angler (Data Pemancing)')
                    ->searchable()
                    ->nullable()
                    ->live()
                    ->afterStateUpdated(function ($state, $set) {
                        if ($state) {
                            $angler = \App\Models\Angler::find($state);
                            if ($angler) {
                                $set('name', $angler->nama_lengkap);
                                $set('phone_number', $angler->nomor_wa);
                            }
                        }
                    }),
                TextInput::make('name')
                    ->label('Nama Pemesan')
                    ->required(),
                TextInput::make('phone_number')
                    ->label('Nomor WhatsApp')
                    ->tel()
                    ->required(),
                TextInput::make('participants_count')
                    ->required()
                    ->numeric()
                    ->live()
                    ->afterStateUpdated(function ($get, $set) {
                        self::updateTotalPrice($get, $set);
                    }),
                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->required()
                    ->default('pending'),
                TextInput::make('total_price')
                    ->numeric()
                    ->prefix('Rp')
                    ->readOnly()
                    ->dehydrated(),
                \Filament\Forms\Components\Select::make('payment_method')
                    ->options([
                        'Transfer' => 'Transfer',
                        'Cash/Bayar di Tempat' => 'Cash/Bayar di Tempat',
                    ])
                    ->label('Metode Pembayaran')
                    ->nullable(),
                \Filament\Forms\Components\Select::make('payment_status')
                    ->options([
                        'Belum Bayar' => 'Belum Bayar',
                        'Lunas' => 'Lunas',
                    ])
                    ->default('Belum Bayar')
                    ->required(),
                \Filament\Forms\Components\FileUpload::make('proof_of_payment')
                    ->image()
                    ->directory('proofs'),
            ]);
    }

    protected static function updateTotalPrice($get, $set): void
    {
        $spotId = $get('spot_id');
        $participantsCount = (int) $get('participants_count');

        if ($spotId && $participantsCount > 0) {
            $spot = \App\Models\Spot::find($spotId);
            if ($spot) {
                $set('total_price', $participantsCount * $spot->harga_dasar_per_orang);
            }
        } else {
            $set('total_price', 0);
        }
    }
}

