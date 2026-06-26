<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use App\Models\FishingSession;
use App\Models\Spot;
use Carbon\Carbon;

class ReportDataSeeder extends Seeder
{
    public function run(): void
    {
        $sessions = FishingSession::all();
        $spots = Spot::all();
        
        if ($sessions->isEmpty() || $spots->isEmpty()) {
            $this->command->error('No sessions or spots available.');
            return;
        }

        $paymentMethods = ['Transfer Bank', 'Tunai', 'Qris', 'E-Wallet'];
        $firstNames = ['Agus', 'Budi', 'Cipto', 'Doni', 'Eko', 'Fajar', 'Gilang', 'Hadi', 'Iwan', 'Joko'];
        $lastNames = ['Pratama', 'Saputra', 'Setiawan', 'Wijaya', 'Nugroho', 'Kurniawan', 'Santoso', 'Gunawan'];

        // Create 100 random confirmed reservations over the last 30 days
        for ($i = 0; $i < 100; $i++) {
            $date = Carbon::now()->subDays(rand(0, 30));
            $session = $sessions->random();
            $spot = $spots->random();
            $participants = rand(1, $spot->kapasitas_maksimal);
            
            // Calculate random price based on spot and session
            $totalPrice = ($spot->harga_dasar_per_orang * $participants) + $session->price;

            Reservation::create([
                'reservation_date' => $date->toDateString(),
                'fishing_session_id' => $session->id,
                'spot_id' => $spot->id,
                'name' => $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)],
                'phone_number' => '081' . rand(100000000, 999999999),
                'participants_count' => $participants,
                'status' => 'confirmed',
                'total_price' => $totalPrice,
                'payment_status' => 'Lunas',
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }
        
        // Also create a few cancelled and pending ones just for noise
        for ($i = 0; $i < 20; $i++) {
            $date = Carbon::now()->subDays(rand(0, 30));
            $session = $sessions->random();
            $spot = $spots->random();
            $participants = rand(1, $spot->kapasitas_maksimal);
            
            $statusOptions = ['pending', 'cancelled'];
            $selectedStatus = $statusOptions[array_rand($statusOptions)];
            
            $totalPrice = ($spot->harga_dasar_per_orang * $participants) + $session->price;

            Reservation::create([
                'reservation_date' => $date->toDateString(),
                'fishing_session_id' => $session->id,
                'spot_id' => $spot->id,
                'name' => $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)],
                'phone_number' => '082' . rand(100000000, 999999999),
                'participants_count' => $participants,
                'status' => $selectedStatus,
                'total_price' => $totalPrice,
                'payment_status' => 'Belum Bayar',
                'payment_method' => null,
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }

        $this->command->info('120 random reservations created successfully for financial reporting.');
    }
}
