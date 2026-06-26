<div class="max-w-xl mx-auto p-4 sm:p-6 bg-white rounded-2xl shadow-xl border border-blue-50 mt-8 mb-12">
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-blue-900 mb-2">Reservasi Spot Mancing</h2>
        <p class="text-blue-600 text-sm">Pilih jadwal dan kolam mancing favorit Anda di Pemancingan Bahari.</p>
    </div>

    @if (session()->has('success'))
        <div class="p-4 mb-6 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="p-4 mb-6 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit.prevent="submit" class="space-y-5">
        
        <!-- Pilihan Jadwal -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-blue-900 mb-1">Tanggal</label>
                <input type="date" wire:model.live="reservation_date" class="w-full px-4 py-2 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm text-sm text-slate-800 placeholder-slate-400" min="{{ date('Y-m-d') }}">
                @error('reservation_date') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-blue-900 mb-1">Sesi Waktu</label>
                <select wire:model.live="fishing_session_id" class="w-full px-4 py-2 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm text-sm bg-white text-slate-800">
                    <option value="">-- Pilih Sesi --</option>
                    @foreach($sessions as $session)
                        <option value="{{ $session->id }}">{{ $session->name }} ({{ \Carbon\Carbon::parse($session->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($session->end_time)->format('H:i') }})</option>
                    @endforeach
                </select>
                @error('fishing_session_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Pilihan Spot -->
        <div>
            <label class="block text-sm font-semibold text-blue-900 mb-1">Lapak / Spot Pancing</label>
            <select wire:model.live="spot_id" class="w-full px-4 py-2 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm text-sm bg-white text-slate-800">
                <option value="">-- Pilih Spot --</option>
                @foreach($spots as $spot)
                    <option value="{{ $spot->id }}">{{ $spot->nama_lapak }} (Rp {{ number_format($spot->harga_dasar_per_orang, 0, ',', '.') }} / orang)</option>
                @endforeach
            </select>
            @error('spot_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Data Pemesan -->
        <div>
            <label class="block text-sm font-semibold text-blue-900 mb-1">Nama Lengkap</label>
            <input type="text" wire:model.defer="name" class="w-full px-4 py-2 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm text-sm text-slate-800 placeholder-slate-400" placeholder="Masukkan nama Anda">
            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-blue-900 mb-1">Nomor WhatsApp</label>
                <input type="text" wire:model.defer="phone_number" class="w-full px-4 py-2 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm text-sm text-slate-800 placeholder-slate-400" placeholder="08...">
                @error('phone_number') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-blue-900 mb-1">Jumlah Orang</label>
                <input type="number" wire:model.live="participants_count" min="1" class="w-full px-4 py-2 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm text-sm text-slate-800 placeholder-slate-400" placeholder="1">
                @error('participants_count') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Indikator Kuota & Harga -->
        @if($fishing_session_id && $spot_id && $reservation_date)
            <div class="p-4 rounded-xl border {{ $is_available ? 'bg-blue-50 border-blue-200' : 'bg-red-50 border-red-200' }}">
                <div class="flex items-start">
                    <div class="flex-shrink-0 mt-0.5">
                        @if($is_available)
                            <svg class="h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        @else
                            <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        @endif
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium {{ $is_available ? 'text-blue-800' : 'text-red-800' }}">
                            {{ $availability_message }}
                        </h3>
                        @if($is_available)
                            <div class="mt-2 text-sm text-blue-700">
                                Total Harga: <span class="font-bold text-lg">Rp {{ number_format($total_price, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Metode Pembayaran -->
        <div>
            <label class="block text-sm font-semibold text-blue-900 mb-1">Metode Pembayaran</label>
            <select wire:model.defer="payment_method" class="w-full px-4 py-2 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm text-sm bg-white text-slate-800">
                <option value="">-- Pilih Metode Pembayaran --</option>
                <option value="Transfer">Transfer</option>
                <option value="Cash/Bayar di Tempat">Cash / Bayar di Tempat</option>
            </select>
            @error('payment_method') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <button type="submit" 
            class="w-full mt-4 bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white font-bold py-3 px-4 rounded-xl shadow-lg transform transition hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-blue-300 disabled:opacity-50 disabled:cursor-not-allowed"
            wire:loading.attr="disabled"
            @if(!$is_available) disabled @endif
        >
            <span wire:loading.remove>Booking Sekarang</span>
            <span wire:loading>Memproses...</span>
        </button>
    </form>
</div>
