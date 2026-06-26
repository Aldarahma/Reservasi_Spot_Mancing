<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:send-reminders')]
#[Description('Send WhatsApp reminders for reservations scheduled tomorrow')]
class SendReminders extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tomorrow = \Carbon\Carbon::tomorrow()->toDateString();
        $this->info("Checking reservations for tomorrow: {$tomorrow}");

        $reservations = \App\Models\Reservation::whereDate('reservation_date', $tomorrow)
            ->where('status', 'confirmed')
            ->where('payment_status', 'Lunas')
            ->with(['fishingSession', 'spot'])
            ->get();

        if ($reservations->isEmpty()) {
            $this->info("No reservations found for tomorrow.");
            return;
        }

        $waService = new \App\Services\WhatsAppService();
        $count = 0;

        foreach ($reservations as $res) {
            $sessionName = $res->fishingSession->name ?? 'Sesi';
            $spotName = $res->spot->nama_lapak ?? 'Lapak';
            
            $message = "Halo {$res->name},\n\n";
            $message .= "Ini adalah pengingat otomatis dari SIMANCING (Pemancingan Bahari).\n\n";
            $message .= "Anda memiliki jadwal memancing *BESOK*:\n";
            $message .= "- Sesi: {$sessionName}\n";
            $message .= "- Lapak: {$spotName}\n";
            $message .= "- Peserta: {$res->participants_count} Orang\n\n";
            $message .= "Pastikan Anda membawa struk bukti reservasi dan peralatan pancing Anda. Sampai jumpa besok!";

            if ($waService->sendMessage($res->phone_number, $message)) {
                $this->info("Sent reminder to {$res->phone_number} (Reservation #{$res->id})");
                $count++;
            } else {
                $this->error("Failed to send reminder to {$res->phone_number} (Reservation #{$res->id})");
            }
        }

        $this->info("Finished sending {$count} reminders.");
    }
}
