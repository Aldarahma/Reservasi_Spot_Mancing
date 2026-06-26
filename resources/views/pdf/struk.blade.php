<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Reservasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        .content {
            margin-bottom: 20px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            color: #777;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
            color: #fff;
        }
        .badge-success {
            background-color: #28a745;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>SIMANCING - Pemancingan Bahari</h1>
    </div>

    <div class="content">
        <p><strong>No. Reservasi:</strong> #{{ str_pad($reservation->id, 5, '0', STR_PAD_LEFT) }}</p>
        <p><strong>Tanggal Booking:</strong> {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d F Y') }}</p>
        <p><strong>Nama Pemesan:</strong> {{ $reservation->name }} ({{ $reservation->phone_number }})</p>
        <p><strong>Sesi Mancing:</strong> {{ $reservation->fishingSession->name }} ({{ \Carbon\Carbon::parse($reservation->fishingSession->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->fishingSession->end_time)->format('H:i') }})</p>
        <p><strong>Lapak:</strong> {{ $reservation->spot->nama_lapak }}</p>
        <p><strong>Jumlah Pemancing:</strong> {{ $reservation->participants_count }} Orang</p>
        <p><strong>Status Pembayaran:</strong> <span class="badge badge-success">{{ strtoupper($reservation->payment_status) }}</span></p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th>Harga Satuan</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Sewa Lapak ({{ $reservation->spot->nama_lapak }})</td>
                <td>Rp {{ number_format($reservation->spot->harga_dasar_per_orang, 0, ',', '.') }}</td>
                <td>{{ $reservation->participants_count }}</td>
                <td>Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" style="text-align:right">Total Dibayar:</th>
                <th>Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Terima kasih telah memancing di Pemancingan Bahari!</p>
        <p>Struk ini adalah bukti reservasi yang sah. Harap ditunjukkan kepada petugas saat check-in.</p>
    </div>

</body>
</html>
