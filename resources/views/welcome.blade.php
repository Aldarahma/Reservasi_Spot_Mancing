<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Spot Mancing - Pemancingan Bahari</title>
    <meta name="description" content="Sistem Informasi Manajemen dan Reservasi Spot Mancing di Pemancingan Bahari, Desa Jambu, Semarang.">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Outfit:wght@500;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <i class="ph-fill ph-anchor"></i>
            <span>SIMANCING</span>
        </div>
        <div class="nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#fasilitas">Fasilitas</a>
            <a href="#galeri">Galeri</a>
            <a href="#paket">Paket Mancing</a>
            <a href="{{ route('reservations.check') }}">Cek Status</a>
            <a href="/admin/login" class="btn-login">Login Admin</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero" id="beranda">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <span class="badge">Eksklusif Semarang</span>
            <h1 class="hero-title">Sensasi Memancing<br><span class="text-accent">Terbaik</span> di Pemancingan Bahari</h1>
            <p class="hero-subtitle">Nikmati pengalaman memancing tak terlupakan di spot karang terbaik Desa Jambu dengan fasilitas premium dan hasil tangkapan melimpah.</p>
            <div class="hero-cta">
                <a href="#paket" class="btn-primary">
                    Reservasi Sekarang
                    <i class="ph-bold ph-arrow-right"></i>
                </a>
                <a href="#fasilitas" class="btn-secondary">Lihat Fasilitas</a>
            </div>
        </div>
    </header>

    <!-- Features Section -->
    <section class="features" id="fasilitas">
        <div class="section-header">
            <h2>Kenapa Memilih <span class="text-accent">SIMANCING</span>?</h2>
            <p>Kami menawarkan pengalaman memancing yang nyaman dan aman.</p>
        </div>
        <div class="feature-grid">
            <div class="feature-card glass">
                <div class="feature-icon"><i class="ph-fill ph-boat"></i></div>
                <h3>Fasilitas Lengkap</h3>
                <p>Mulai dari perahu yang aman, alat pancing sewaan, hingga area bersantai.</p>
            </div>
            <div class="feature-card glass">
                <div class="feature-icon"><i class="ph-fill ph-fish"></i></div>
                <h3>Beragam Ikan Karang</h3>
                <p>Spot kaya nutrisi membuat ikan karang besar sering berkumpul di area ini.</p>
            </div>
            <div class="feature-card glass">
                <div class="feature-icon"><i class="ph-fill ph-map-pin"></i></div>
                <h3>Lokasi Strategis</h3>
                <p>Terletak di Desa Jambu, Semarang, mudah diakses dengan pemandangan sunset memukau.</p>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery" id="galeri" style="padding: 4rem 5%; background-color: var(--surface);">
        <div class="section-header">
            <h2>Galeri <span class="text-accent">Spot Kami</span></h2>
            <p>Lihat keindahan lokasi dan hasil tangkapan di Pemancingan Bahari.</p>
        </div>
        <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
            @forelse($photos as $photo)
            <div class="gallery-card glass" style="border-radius: 12px; overflow: hidden; position: relative;">
                <img src="{{ Storage::url($photo->image) }}" alt="{{ $photo->title }}" style="width: 100%; height: 250px; object-fit: cover;">
                <div class="gallery-info" style="padding: 1rem;">
                    <h3 style="font-size: 1.25rem; font-weight: 700;">{{ $photo->title }}</h3>
                    @if($photo->description)
                    <p style="font-size: 0.9rem; color: #a1a1aa; margin-top: 0.5rem;">{{ $photo->description }}</p>
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-state glass" style="grid-column: 1 / -1; padding: 3rem; text-align: center;">
                <i class="ph-regular ph-image" style="font-size: 3rem; color: var(--accent); margin-bottom: 1rem;"></i>
                <p>Belum ada foto di galeri.</p>
            </div>
            @endforelse
        </div>
    </section>

    <!-- Livewire Booking Form Section -->
    <section id="paket" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <livewire:booking-form />
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <div class="logo">
                    <i class="ph-fill ph-anchor"></i>
                    <span>SIMANCING</span>
                </div>
                <p>Spot Mancing Premium di Pemancingan Bahari, Desa Jambu, Semarang.</p>
            </div>
            <div class="footer-links">
                <p>&copy; 2026 Reservasi Spot Mancing. All rights reserved.</p>
            </div>
        </div>
    </footer>
    </script>
    @livewireScripts
</body>
</html>
