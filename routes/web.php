<?php

use Illuminate\Support\Facades\Route;

use App\Models\FishingSession;
use App\Http\Controllers\ReservationController;

use App\Models\SpotPhoto;

Route::get('/simancing', function () {
    $sessions = FishingSession::where('is_active', true)->get();
    $photos = SpotPhoto::latest()->get();
    return view('welcome', compact('sessions', 'photos'));
});

Route::redirect('/', '/simancing');

Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');

Route::get('/cek-pesanan', [ReservationController::class, 'checkStatus'])->name('reservations.check');
Route::post('/cek-pesanan', [ReservationController::class, 'processCheck'])->name('reservations.process_check');
Route::post('/upload-proof/{reservation}', [ReservationController::class, 'uploadProof'])->name('reservations.upload_proof');
Route::get('/struk/{reservation}', [ReservationController::class, 'downloadStruk'])->name('reservations.struk');

Route::get('/laporan-keuangan/pdf', [\App\Http\Controllers\ReportController::class, 'downloadPdf'])->name('laporan.pdf');
