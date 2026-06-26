<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function downloadPdf(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date|after_or_equal:start',
        ]);

        $start = \Carbon\Carbon::parse($request->start)->startOfDay();
        $end = \Carbon\Carbon::parse($request->end)->endOfDay();

        $reservations = \App\Models\Reservation::whereBetween('reservation_date', [$start, $end])
            ->where('status', 'confirmed')
            ->where('payment_status', 'Lunas')
            ->with(['fishingSession', 'spot'])
            ->get();

        $totalRevenue = $reservations->sum('total_price');
        $totalParticipants = $reservations->sum('participants_count');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.laporan', compact('reservations', 'start', 'end', 'totalRevenue', 'totalParticipants'));
        
        return $pdf->download('Laporan-Keuangan-SIMANCING.pdf');
    }
}
