<?php

namespace App\Filament\Resources\Reservations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\Reservation;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class ReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reservation_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('fishingSession.name')
                    ->label('Sesi Mancing')
                    ->sortable(),
                TextColumn::make('spot.nama_lapak')
                    ->label('Lapak')
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('phone_number')
                    ->searchable(),
                TextColumn::make('participants_count')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('total_price')
                    ->money('idr')
                    ->sortable(),
                TextColumn::make('payment_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Belum Bayar' => 'danger',
                        'Lunas' => 'success',
                        default => 'gray',
                    }),
                \Filament\Tables\Columns\ImageColumn::make('proof_of_payment'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                \Filament\Actions\ExportAction::make()
                    ->exporter(\App\Filament\Exports\ReservationExporter::class),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('catatTangkapan')
                    ->label('Catat Tangkapan')
                    ->icon('heroicon-o-scale')
                    ->color('info')
                    ->form([
                        Textarea::make('ikan_tangkapan')
                            ->label('Ikan Tangkapan (Deskripsi)')
                            ->required(),
                        TextInput::make('total_berat_kg')
                            ->label('Total Berat (Kg)')
                            ->numeric()
                            ->required(),
                        TextInput::make('jenis_umpan')
                            ->label('Jenis Umpan'),
                        Select::make('kondisi_air')
                            ->label('Kondisi Air')
                            ->options([
                                'pasang' => 'Pasang',
                                'surut' => 'Surut',
                                'jernih' => 'Jernih',
                                'keruh' => 'Keruh',
                            ]),
                        Textarea::make('catatan_tambahan')
                            ->label('Catatan Tambahan'),
                    ])
                    ->action(function (Reservation $record, array $data): void {
                        $record->catchReport()->updateOrCreate(
                            ['reservation_id' => $record->id],
                            $data
                        );
                    })
                    ->visible(fn (Reservation $record) => $record->status === 'confirmed'),
                Action::make('downloadStruk')
                    ->label('Download Struk')
                    ->icon('heroicon-o-printer')
                    ->color('secondary')
                    ->url(fn (Reservation $record) => url('/struk/' . $record->id))
                    ->openUrlInNewTab()
                    ->visible(fn (Reservation $record) => $record->status === 'confirmed' && $record->payment_status === 'Lunas'),
                Action::make('confirm')
                    ->label('Confirm')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(fn (Reservation $record) => $record->update(['status' => 'confirmed']))
                    ->requiresConfirmation()
                    ->visible(fn (Reservation $record) => $record->status === 'pending'),
                Action::make('cancel')
                    ->label('Cancel')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->action(fn (Reservation $record) => $record->update(['status' => 'cancelled']))
                    ->requiresConfirmation()
                    ->visible(fn (Reservation $record) => $record->status === 'pending'),
                Action::make('markAsPaid')
                    ->label('Tandai Lunas')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->action(fn (Reservation $record) => $record->update(['payment_status' => 'Lunas']))
                    ->requiresConfirmation()
                    ->visible(fn (Reservation $record) => $record->payment_status === 'Belum Bayar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
