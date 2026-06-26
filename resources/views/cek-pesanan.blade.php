<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Pesanan - Reservasi Spot Mancing</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        .container {
            max-width: 800px;
            margin: 3rem auto;
            padding: 2rem;
            min-height: 70vh;
        }
        .header-link {
            display: inline-block;
            margin-bottom: 2rem;
            color: var(--accent);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .header-link:hover {
            color: var(--text-primary);
        }
        .reservation-card {
            background: var(--bg-darker);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .badge.pending { background: rgba(245, 158, 11, 0.2); color: #f59e0b; }
        .badge.confirmed { background: rgba(16, 185, 129, 0.2); color: #10b981; }
        .badge.cancelled { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
        
        .badge.unpaid { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
        .badge.paid { background: rgba(16, 185, 129, 0.2); color: #10b981; }
        
        .upload-section {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--glass-border);
        }
    </style>
</head>
<body class="theme-dark">
    <div class="container glass">
        <a href="{{ url('/') }}" class="header-link"><i class="ph ph-arrow-left"></i> Kembali ke Beranda</a>
        
        <h1 style="margin-bottom: 1.5rem;">Cek Status Pesanan</h1>
        
        <form action="{{ route('reservations.process_check') }}" method="POST" style="margin-bottom: 3rem;">
            @csrf
            <div class="form-group">
                <label>Masukkan Nomor WhatsApp Anda</label>
                <div style="display: flex; gap: 1rem;">
                    <input type="tel" name="phone_number" required placeholder="Contoh: 08123456789" style="flex: 1;" value="{{ request('phone_number') }}">
                    <button type="submit" class="btn-primary">Cari Pesanan</button>
                </div>
            </div>
        </form>

        @if(session('success'))
            <div style="padding: 1rem; background: rgba(16,185,129,0.2); color:#10b981; border-radius:8px; margin-bottom: 1rem;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="padding: 1rem; background: rgba(239,68,68,0.2); color:#ef4444; border-radius:8px; margin-bottom: 1rem;">
                {{ session('error') }}
            </div>
        @endif

        @if(isset($reservations))
            @if($reservations->isEmpty())
                <p class="text-secondary text-center" style="padding: 3rem 0;">Tidak ada pesanan ditemukan dengan nomor tersebut.</p>
            @else
                @foreach($reservations as $res)
                    <div class="reservation-card">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                            <div>
                                <h3>{{ $res->fishingSession->name ?? 'Sesi Dihapus' }}</h3>
                                <p class="text-secondary" style="margin-top: 0.25rem;">
                                    <i class="ph ph-calendar"></i> {{ \Carbon\Carbon::parse($res->reservation_date)->format('d M Y') }}
                                </p>
                            </div>
                            <div style="text-align: right;">
                                <div style="margin-bottom: 0.5rem;">
                                    Status: <span class="badge {{ $res->status }}">{{ ucfirst($res->status) }}</span>
                                </div>
                                <div>
                                    Bayar: <span class="badge {{ $res->payment_status }}">{{ ucfirst($res->payment_status) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <small class="text-secondary">Atas Nama</small>
                                <div>{{ $res->name }}</div>
                            </div>
                            <div>
                                <small class="text-secondary">Jumlah Peserta</small>
                                <div>{{ $res->participants_count }} Orang</div>
                            </div>
                        </div>

                        <div style="background: rgba(2,6,23,0.5); padding: 1rem; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <small class="text-secondary">Total Tagihan</small>
                                <div style="font-size: 1.25rem; font-weight: 700; color: var(--accent);">
                                    Rp {{ number_format($res->total_price, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        @if($res->payment_status === 'Belum Bayar' && !$res->proof_of_payment)
                            <div class="upload-section">
                                <p style="margin-bottom: 1rem; font-size: 0.9rem;">Silakan transfer sebesar <strong>Rp {{ number_format($res->total_price, 0, ',', '.') }}</strong> ke salah satu rekening berikut:</p>
                                <ul style="margin-bottom: 1rem; list-style-type: none; padding-left: 0; color: var(--accent); font-weight: bold; line-height: 1.6;">
                                    <li><i class="ph-fill ph-bank"></i> BCA: 1234567890 a.n. Pemancingan Bahari</li>
                                    <li><i class="ph-fill ph-bank"></i> BRI: 0987654321 a.n. Pemancingan Bahari</li>
                                    <li><i class="ph-fill ph-bank"></i> Mandiri: 1122334455 a.n. Pemancingan Bahari</li>
                                </ul>
                                
                                <form action="{{ route('reservations.upload_proof', $res->id) }}" method="POST" enctype="multipart/form-data" style="display: flex; gap: 1rem; align-items: center;">
                                    @csrf
                                    <input type="file" name="proof_of_payment" accept="image/*" required style="flex: 1; padding: 0.5rem; background: var(--bg-dark); border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-primary);">
                                    <button type="submit" class="btn-primary" style="padding: 0.5rem 1.5rem;">Upload Struk</button>
                                </form>
                            </div>
                        @elseif($res->proof_of_payment && $res->payment_status === 'Belum Bayar')
                            <div class="upload-section">
                                <p class="text-secondary"><i class="ph ph-check-circle" style="color: #10b981;"></i> Bukti pembayaran telah diunggah. Menunggu verifikasi admin.</p>
                            </div>
                        @elseif($res->payment_status === 'Lunas' && $res->status === 'confirmed')
                            <div class="upload-section" style="text-align: center;">
                                <a href="{{ route('reservations.struk', $res->id) }}" target="_blank" class="btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none; padding: 0.75rem 2rem;">
                                    <i class="ph ph-printer"></i> Download Struk PDF
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            @endif
        @endif
    </div>
</body>
</html>
