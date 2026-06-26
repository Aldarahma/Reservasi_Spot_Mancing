<?php

namespace App\Observers;

use App\Models\Reservation;

class ReservationObserver
{
    /**
     * Handle the Reservation "created" event.
     */
    public function created(Reservation $reservation): void
    {
        //
    }

    /**
     * Handle the Reservation "updated" event.
     */
    public function updated(Reservation $reservation): void
    {
        // Check if the status or payment_status just changed to confirmed and Lunas
        if ($reservation->wasChanged(['status', 'payment_status'])) {
            if ($reservation->status === 'confirmed' && $reservation->payment_status === 'Lunas') {
                
                // Only send if it was just confirmed/paid (not already confirmed before this update)
                // We check the original values to ensure we don't spam.
                $originalStatus = $reservation->getOriginal('status');
                $originalPayment = $reservation->getOriginal('payment_status');
                
                if ($originalStatus !== 'confirmed' || $originalPayment !== 'Lunas') {
                    $waService = new \App\Services\WhatsAppService();
                    
                    $sessionName = $reservation->fishingSession->name ?? 'Sesi';
                    $spotName = $reservation->spot->nama_lapak ?? 'Lapak';
                    $strukUrl = url('/struk/' . $reservation->id);
                    $date = \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y');

                    $message = "Halo {$reservation->name},\n\n";
                    $message .= "Reservasi Anda di SIMANCING (Pemancingan Bahari) telah *DIKONFIRMASI* dan *LUNAS*.\n\n";
                    $message .= "Detail:\n";
                    $message .= "- Tanggal: {$date}\n";
                    $message .= "- Sesi: {$sessionName}\n";
                    $message .= "- Lapak: {$spotName}\n";
                    $message .= "- Peserta: {$reservation->participants_count} Orang\n\n";
                    $message .= "Silakan unduh struk resmi Anda melalui tautan berikut:\n{$strukUrl}\n\n";
                    $message .= "Terima kasih dan selamat memancing!";

                    $waService->sendMessage($reservation->phone_number, $message);
                }
            }
        }
    }

    /**
     * Handle the Reservation "deleted" event.
     */
    public function deleted(Reservation $reservation): void
    {
        //
    }

    /**
     * Handle the Reservation "restored" event.
     */
    public function restored(Reservation $reservation): void
    {
        //
    }

    /**
     * Handle the Reservation "force deleted" event.
     */
    public function forceDeleted(Reservation $reservation): void
    {
        //
    }
}
