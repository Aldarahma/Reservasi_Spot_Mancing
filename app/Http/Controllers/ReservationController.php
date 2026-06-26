<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\FacilityHoliday;
use App\Models\FishingSession;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'fishing_session_id' => 'required|exists:fishing_sessions,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'participants_count' => 'required|integer|min:1',
        ]);

        // 1. Check if it's a holiday
        $isHoliday = FacilityHoliday::whereDate('holiday_date', $request->reservation_date)->exists();
        if ($isHoliday) {
            return back()->with('error', 'Maaf, fasilitas tutup pada tanggal tersebut (Hari Libur).')->withInput();
        }

        // 2. Check quota
        $session = FishingSession::findOrFail($request->fishing_session_id);
        
        $bookedParticipants = Reservation::where('fishing_session_id', $session->id)
            ->whereDate('reservation_date', $request->reservation_date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->sum('participants_count');

        $availableQuota = $session->quota - $bookedParticipants;

        if ($request->participants_count > $availableQuota) {
            return back()->with('error', 'Maaf, kuota sesi tidak mencukupi. Sisa kuota: ' . max(0, $availableQuota))->withInput();
        }

        // 3. Create Reservation
        Reservation::create([
            'fishing_session_id' => $request->fishing_session_id,
            'reservation_date' => $request->reservation_date,
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'participants_count' => $request->participants_count,
            'status' => 'pending',
            'total_price' => $session->price * $request->participants_count,
        ]);

        return back()->with('success', 'Reservasi berhasil dibuat! Silakan tunggu konfirmasi.');
    }

    public function checkStatus(Request $request)
    {
        if ($request->has('phone_number')) {
            $reservations = Reservation::where('phone_number', $request->phone_number)
                ->with('fishingSession')
                ->orderBy('created_at', 'desc')
                ->get();
            return view('cek-pesanan', compact('reservations'));
        }
        return view('cek-pesanan');
    }

    public function processCheck(Request $request)
    {
        $request->validate(['phone_number' => 'required|string']);
        
        $reservations = Reservation::where('phone_number', $request->phone_number)
            ->with('fishingSession')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('cek-pesanan', compact('reservations'));
    }

    public function uploadProof(Request $request, Reservation $reservation)
    {
        $request->validate([
            'proof_of_payment' => 'required|image|max:2048',
        ]);

        if ($request->hasFile('proof_of_payment')) {
            $path = $request->file('proof_of_payment')->store('proofs', 'public');
            $reservation->update(['proof_of_payment' => $path]);
            return back()->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi admin.');
        }

        return back()->with('error', 'Gagal mengunggah bukti.');
    }

    public function downloadStruk(Reservation $reservation)
    {
        if ($reservation->status !== 'confirmed' || $reservation->payment_status !== 'Lunas') {
            abort(403, 'Struk hanya tersedia untuk reservasi yang sudah dikonfirmasi dan lunas.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.struk', compact('reservation'));
        
        return $pdf->download('Struk-Reservasi-SIMANCING-'.$reservation->id.'.pdf');
    }
}
