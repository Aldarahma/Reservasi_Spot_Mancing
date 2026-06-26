<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Schemas\Schema;
use Filament\Forms\Components\DatePicker;
use Filament\Actions\Action;

class LaporanKeuangan extends Page implements HasForms
{
    use InteractsWithForms;

    public static function getNavigationIcon(): string|\Illuminate\View\ComponentAttributeBag|null
    {
        return 'heroicon-o-document-chart-bar';
    }

    public static function getNavigationLabel(): string
    {
        return 'Laporan Keuangan';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Laporan';
    }

    public function getTitle(): string|\Illuminate\Contracts\Support\Htmlable
    {
        return 'Cetak Laporan Keuangan';
    }

    protected string $view = 'filament.pages.laporan-keuangan';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'start_date' => now()->startOfMonth()->toDateString(),
            'end_date' => now()->endOfMonth()->toDateString(),
        ]);
    }

    public function form($form)
    {
        return $form
            ->schema([
                DatePicker::make('start_date')
                    ->label('Tanggal Mulai')
                    ->required(),
                DatePicker::make('end_date')
                    ->label('Tanggal Akhir')
                    ->required(),
            ])
            ->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak Laporan PDF')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->action(function () {
                    $data = $this->form->getState();
                    return redirect()->route('laporan.pdf', [
                        'start' => $data['start_date'],
                        'end' => $data['end_date']
                    ]);
                }),
        ];
    }
}
