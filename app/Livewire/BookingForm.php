<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\FishingSession;
use App\Models\Spot;
use App\Models\Angler;
use App\Models\Reservation;
use Carbon\Carbon;

class BookingForm extends Component
{
    public $name;
    public $phone_number;
    public $participants_count = 1;
    public $reservation_date;
    public $fishing_session_id;
    public $spot_id;
    public $payment_method;

    public $sessions = [];
    public $spots = [];
    public $total_price = 0;
    public $availability_message = '';
    public $is_available = false;

    public function mount()
    {
        $this->sessions = FishingSession::where('is_active', true)->get();
        $this->spots = Spot::where('status', 'tersedia')->get();
        $this->reservation_date = Carbon::tomorrow()->format('Y-m-d');
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['reservation_date', 'fishing_session_id', 'spot_id', 'participants_count'])) {
            $this->checkAvailability();
        }
    }

    public function checkAvailability()
    {
        if (!$this->reservation_date || !$this->fishing_session_id || !$this->spot_id || !$this->participants_count) {
            $this->is_available = false;
            $this->availability_message = '';
            $this->total_price = 0;
            return;
        }

        $spot = Spot::find($this->spot_id);
        
        if (!$spot) return;

        // Calculate booked participants
        $bookedCount = Reservation::where('reservation_date', $this->reservation_date)
            ->where('fishing_session_id', $this->fishing_session_id)
            ->where('spot_id', $this->spot_id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->sum('participants_count');

        $remaining_quota = $spot->kapasitas_maksimal - $bookedCount;

        if ($this->participants_count > $remaining_quota) {
            $this->is_available = false;
            $this->availability_message = "Maaf, sisa kuota spot ini hanya " . $remaining_quota . " orang.";
            $this->total_price = 0;
        } else {
            $this->is_available = true;
            $this->availability_message = "Spot tersedia! Sisa kuota: " . $remaining_quota . " orang.";
            $this->total_price = $spot->harga_dasar_per_orang * $this->participants_count;
        }
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'participants_count' => 'required|integer|min:1',
            'reservation_date' => 'required|date|after_or_equal:today',
            'fishing_session_id' => 'required|exists:fishing_sessions,id',
            'spot_id' => 'required|exists:spots,id',
            'payment_method' => 'required|in:Transfer,Cash/Bayar di Tempat',
        ]);

        $this->checkAvailability();

        if (!$this->is_available) {
            session()->flash('error', 'Gagal memproses booking. Kuota tidak mencukupi.');
            return;
        }

        // Cari atau buat Angler berdasarkan nomor_wa
        $angler = Angler::where('nomor_wa', $this->phone_number)->first();
        if (!$angler) {
            $angler = Angler::create([
                'nomor_wa' => $this->phone_number,
                'nama_lengkap' => $this->name,
                'user_id' => auth()->id(),
            ]);
        } else {
            if (auth()->check() && !$angler->user_id) {
                $angler->update(['user_id' => auth()->id()]);
            }
        }

        $reservation = Reservation::create([
            'name' => $this->name,
            'phone_number' => $this->phone_number,
            'participants_count' => $this->participants_count,
            'reservation_date' => $this->reservation_date,
            'fishing_session_id' => $this->fishing_session_id,
            'spot_id' => $this->spot_id,
            'angler_id' => $angler->id,
            'status' => 'pending',
            'total_price' => $this->total_price,
            'payment_status' => 'Belum Bayar',
            'payment_method' => $this->payment_method,
        ]);

        if ($this->payment_method === 'Transfer') {
            session()->flash('success', 'Booking berhasil dibuat! Silakan unggah bukti transfer pembayaran Anda.');
            return redirect('/cek-pesanan?phone_number=' . urlencode($this->phone_number));
        }

        session()->flash('success', 'Booking berhasil dibuat! Total yang harus dibayar di tempat: Rp ' . number_format($this->total_price, 0, ',', '.'));
        
        // Reset form
        $this->reset(['name', 'phone_number', 'participants_count', 'fishing_session_id', 'spot_id', 'payment_method']);
        $this->mount();
        $this->is_available = false;
        $this->availability_message = '';
    }

    public function render()
    {
        return view('livewire.booking-form');
    }
}
