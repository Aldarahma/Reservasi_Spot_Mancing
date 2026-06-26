<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FishingSession;
use App\Models\Spot;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Roles
        $roles = ['super_admin', 'Admin', 'Pengelola', 'Kasir', 'Pemancing'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        // 2. Create Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );
        $admin->assignRole('super_admin');

        $testUser = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]
        );
        $testUser->assignRole('Pemancing');

        // 3. Create Sessions
        FishingSession::firstOrCreate(
            ['name' => 'pagi'],
            [
                'start_time' => '08:00:00',
                'end_time' => '12:00:00',
                'quota' => 10,
                'is_active' => true,
                'price' => 50000,
            ]
        );

        FishingSession::firstOrCreate(
            ['name' => 'sore'],
            [
                'start_time' => '15:00:00',
                'end_time' => '19:00:00',
                'quota' => 10,
                'is_active' => true,
                'price' => 50000,
            ]
        );

        // 4. Create Spots
        $spot1 = Spot::firstOrCreate(
            ['nama_lapak' => 'Lapak 1'],
            [
                'deskripsi' => 'Lapak pancing bambu standar nomor 1.',
                'kapasitas_maksimal' => 2,
                'harga_dasar_per_orang' => 25000,
                'status' => 'tersedia',
            ]
        );

        $spot2 = Spot::firstOrCreate(
            ['nama_lapak' => 'Lapak 2'],
            [
                'deskripsi' => 'Lapak pancing bambu standar nomor 2.',
                'kapasitas_maksimal' => 2,
                'harga_dasar_per_orang' => 25000,
                'status' => 'tersedia',
            ]
        );

        $spotVIP = Spot::firstOrCreate(
            ['nama_lapak' => 'Lapak VIP'],
            [
                'deskripsi' => 'Lapak premium berkapasitas besar dengan atap peneduh.',
                'kapasitas_maksimal' => 5,
                'harga_dasar_per_orang' => 50000,
                'status' => 'tersedia',
            ]
        );

        // 5. Create Anglers
        $angler1 = \App\Models\Angler::firstOrCreate(
            ['nomor_wa' => '081234567890'],
            [
                'nama_lengkap' => 'Budi Mancing',
                'alamat' => 'Jl. Pancing No. 1, Jakarta',
                'user_id' => $testUser->id
            ]
        );

        $angler2 = \App\Models\Angler::firstOrCreate(
            ['nomor_wa' => '089876543210'],
            [
                'nama_lengkap' => 'Andi Strike',
                'alamat' => 'Jl. Umpan No. 2, Bandung',
                'user_id' => null
            ]
        );

        // 6. Create Reservations (Pending, Confirmed, Cancelled, Online, Walk-in)
        $sessionPagi = FishingSession::where('name', 'pagi')->first();
        $sessionSore = FishingSession::where('name', 'sore')->first();

        // Pending Online Booking
        $reservation1 = \App\Models\Reservation::firstOrCreate(
            ['name' => 'Budi Mancing', 'reservation_date' => now()->addDays(1)->toDateString()],
            [
                'fishing_session_id' => $sessionPagi->id,
                'spot_id' => $spot1->id,
                'angler_id' => $angler1->id,
                'phone_number' => '081234567890',
                'participants_count' => 2,
                'status' => 'pending',
                'total_price' => 100000, // 2 * 25000 + 50000
                'payment_status' => 'Belum Bayar',
                'payment_method' => 'Transfer Bank',
            ]
        );

        // Confirmed Walk-in Booking
        $reservation2 = \App\Models\Reservation::firstOrCreate(
            ['name' => 'Andi Strike', 'reservation_date' => now()->toDateString()],
            [
                'fishing_session_id' => $sessionSore->id,
                'spot_id' => $spotVIP->id,
                'angler_id' => $angler2->id,
                'phone_number' => '089876543210',
                'participants_count' => 4,
                'status' => 'confirmed',
                'total_price' => 250000, // 4 * 50000 + 50000
                'payment_status' => 'Lunas',
                'payment_method' => 'Tunai',
            ]
        );

        // Cancelled Booking
        $reservation3 = \App\Models\Reservation::firstOrCreate(
            ['name' => 'Joko Dondong', 'reservation_date' => now()->subDays(2)->toDateString()],
            [
                'fishing_session_id' => $sessionPagi->id,
                'spot_id' => $spot2->id,
                'phone_number' => '08111222333',
                'participants_count' => 1,
                'status' => 'cancelled',
                'total_price' => 75000, // 1 * 25000 + 50000
                'payment_status' => 'Belum Bayar',
                'payment_method' => 'Qris',
            ]
        );

        // 7. Create Catch Reports
        \App\Models\CatchReport::firstOrCreate(
            ['reservation_id' => $reservation2->id],
            [
                'ikan_tangkapan' => 'Ikan Mas, Ikan Nila',
                'total_berat_kg' => 4.5,
                'jenis_umpan' => 'Pelet',
                'kondisi_air' => 'jernih',
                'catatan_tambahan' => 'Mancing seru mantap!'
            ]
        );

        // 8. Create Login Logs
        \App\Models\LoginLog::firstOrCreate(
            ['ip_address' => '192.168.1.100', 'created_at' => now()->subHours(2)],
            [
                'user_id' => $admin->id,
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'status' => 'success'
            ]
        );

        \App\Models\LoginLog::firstOrCreate(
            ['ip_address' => '10.0.0.1', 'created_at' => now()->subDays(1)],
            [
                'user_id' => $testUser->id,
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_6 like Mac OS X) AppleWebKit/605.1.15',
                'status' => 'success'
            ]
        );
    }
}
