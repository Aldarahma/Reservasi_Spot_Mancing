<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; }
        .header p { margin: 5px 0 0 0; color: #666; }
        .summary { margin-bottom: 20px; }
        .summary table { width: 100%; }
        .summary td { padding: 5px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        .table th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <div class="header">
        <h1>LAPORAN KEUANGAN SIMANCING</h1>
        <p>Pemancingan Bahari</p>
        <p>Periode: {{ $start->format('d M Y') }} - {{ $end->format('d M Y') }}</p>
    </div>

    <div class="summary">
        <table>
            <tr>
                <td><strong>Total Pendapatan:</strong></td>
                <td>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Total Kehadiran Pemancing:</strong></td>
                <td>{{ $totalParticipants }} Orang</td>
            </tr>
            <tr>
                <td><strong>Total Reservasi Selesai:</strong></td>
                <td>{{ $reservations->count() }} Transaksi</td>
            </tr>
        </table>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pemesan</th>
                <th>Sesi</th>
                <th>Lapak</th>
                <th>Peserta</th>
                <th>Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservations as $index => $res)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($res->reservation_date)->format('d M Y') }}</td>
                <td>{{ $res->name }}</td>
                <td>{{ $res->fishingSession->name ?? '-' }}</td>
                <td>{{ $res->spot->nama_lapak ?? '-' }}</td>
                <td>{{ $res->participants_count }}</td>
                <td>Rp {{ number_format($res->total_price, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada data transaksi pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
