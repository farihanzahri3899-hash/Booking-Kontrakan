@extends('layouts.app')

@section('title', 'Cari & Booking Kontrakan Impianmu Tanpa Ribet')

@section('content')
    <!-- Hero Section -->
    <div class="relative bg-velvet-burgundy text-white overflow-hidden py-16 sm:py-24">
        <!-- Background Pattern Decor -->
        <div class="absolute inset-0 opacity-[0.12] bg-[radial-gradient(#d4af37_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none"></div>
        <div class="absolute -top-40 -right-40 w-[28rem] h-[28rem] bg-gold-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -left-40 w-[28rem] h-[28rem] bg-brand-500/25 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto space-y-5">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gold-500/10 backdrop-blur border border-gold-400/35 text-xs font-bold text-gold-300 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-gold-400 animate-ping"></span>
                    Platform Sewa Kontrakan #1 Terpercaya
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                    Temukan Kontrakan Nyaman <br class="hidden sm:inline">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-200 via-gold-400 to-amber-200">
                        Sesuai Budget & Lokasi Anda
                    </span>
                </h1>

                <p class="text-base sm:text-lg text-rose-100/80 max-w-2xl mx-auto leading-relaxed">
                    Mulai dari rumah keluarga, paviliun mandiri, hingga petakan minimalis. Terverifikasi langsung tanpa calo dan bebas biaya admin tersembunyi.
                </p>
            </div>

            <!-- Modern Search Box Card -->
            <div class="mt-10 max-w-4xl mx-auto bg-white/95 backdrop-blur rounded-2xl shadow-2xl shadow-brand-950/50 p-4 sm:p-5 text-slate-800 border border-gold-400/35 ring-1 ring-white/40">
                <form action="{{ route('properties.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-4 items-center">
                    <!-- Keyword / Nama -->
                    <div class="sm:col-span-4">
                        <label for="q" class="block text-xs font-bold text-brand-900 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            Cari Kontrakan / Area
                        </label>
                        <input type="text" name="q" id="q" value="{{ request('q') }}" placeholder="Contoh: Gandaria, Pasteur, Margonda..." class="w-full px-3.5 py-2.5 bg-[#faf7f5] border border-stone-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-gold-500 focus:border-brand-600 focus:bg-white transition-all placeholder:text-slate-400">
                    </div>

                    <!-- Kota -->
                    <div class="sm:col-span-3">
                        <label for="city" class="block text-xs font-bold text-brand-900 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Pilih Kota
                        </label>
                        <select name="city" id="city" class="w-full px-3.5 py-2.5 bg-[#faf7f5] border border-stone-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-gold-500 focus:border-brand-600 focus:bg-white transition-all text-slate-700">
                            <option value="">Semua Kota (Seluruh Wilayah)</option>
                            @foreach($allCities as $cityOption)
                                <option value="{{ $cityOption }}" {{ request('city') === $cityOption ? 'selected' : '' }}>
                                    {{ $cityOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tipe Kontrakan -->
                    <div class="sm:col-span-3">
                        <label for="type" class="block text-xs font-bold text-brand-900 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            Tipe Sewa
                        </label>
                        <select name="type" id="type" class="w-full px-3.5 py-2.5 bg-[#faf7f5] border border-stone-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-gold-500 focus:border-brand-600 focus:bg-white transition-all text-slate-700">
                            <option value="">Semua Tipe</option>
                            <option value="rumah" {{ request('type') === 'rumah' ? 'selected' : '' }}>Rumah Kontrakan</option>
                            <option value="petakan" {{ request('type') === 'petakan' ? 'selected' : '' }}>Kontrakan Petakan</option>
                            <option value="paviliun" {{ request('type') === 'paviliun' ? 'selected' : '' }}>Paviliun Mandiri</option>
                            <option value="kost" {{ request('type') === 'kost' ? 'selected' : '' }}>Kost Eksklusif</option>
                        </select>
                    </div>

                    <!-- Tombol Cari -->
                    <div class="sm:col-span-2 pt-2 sm:pt-6">
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-brand-700 via-brand-600 to-brand-700 hover:from-brand-800 hover:to-brand-700 text-gold-100 font-bold rounded-xl shadow-lg shadow-brand-700/30 border border-gold-400/40 transition-all hover:scale-[1.02]">
                            <svg class="w-4 h-4 text-gold-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <span>Cari</span>
                        </button>
                    </div>
                </form>

                <!-- Quick tags under search -->
                <div class="mt-3.5 pt-3 border-t border-stone-100 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                    <span class="font-semibold text-brand-900">Paling Dicari:</span>
                    <a href="{{ route('properties.index', ['city' => 'Jakarta Selatan']) }}" class="px-2.5 py-1 rounded-md bg-brand-50/80 hover:bg-gold-100 text-brand-800 hover:text-brand-950 border border-brand-200/50 transition-colors">Jakarta Selatan</a>
                    <a href="{{ route('properties.index', ['city' => 'Bandung']) }}" class="px-2.5 py-1 rounded-md bg-brand-50/80 hover:bg-gold-100 text-brand-800 hover:text-brand-950 border border-brand-200/50 transition-colors">Bandung</a>
                    <a href="{{ route('properties.index', ['city' => 'Yogyakarta']) }}" class="px-2.5 py-1 rounded-md bg-brand-50/80 hover:bg-gold-100 text-brand-800 hover:text-brand-950 border border-brand-200/50 transition-colors">Yogyakarta (UGM)</a>
                    <a href="{{ route('properties.index', ['type' => 'petakan']) }}" class="px-2.5 py-1 rounded-md bg-brand-50/80 hover:bg-gold-100 text-brand-800 hover:text-brand-950 border border-brand-200/50 transition-colors">Petakan 3 Sekat</a>
                    <a href="{{ route('properties.index', ['max_price' => 2000000]) }}" class="px-2.5 py-1 rounded-md bg-gold-50 hover:bg-gold-200 text-gold-800 border border-gold-300/60 font-semibold transition-colors">&le; Rp 2 Jt/bln</a>
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="mt-12 max-w-4xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                <div class="p-4 rounded-2xl bg-white/[0.05] backdrop-blur border border-gold-400/20 hover:border-gold-400/45 transition-colors">
                    <p class="text-2xl sm:text-3xl font-extrabold text-white">{{ $stats['properties_count'] }}+</p>
                    <p class="text-xs text-rose-100/75 mt-1">Total Unit Kontrakan</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/[0.05] backdrop-blur border border-gold-400/20 hover:border-gold-400/45 transition-colors">
                    <p class="text-2xl sm:text-3xl font-extrabold text-gold-300">{{ $stats['available_count'] }}</p>
                    <p class="text-xs text-rose-100/75 mt-1">Unit Siap Dihuni</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/[0.05] backdrop-blur border border-gold-400/20 hover:border-gold-400/45 transition-colors">
                    <p class="text-2xl sm:text-3xl font-extrabold text-white">{{ $stats['tenants_count'] }}+</p>
                    <p class="text-xs text-rose-100/75 mt-1">Penyewa Terdaftar</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/[0.05] backdrop-blur border border-gold-400/20 hover:border-gold-400/45 transition-colors">
                    <p class="text-2xl sm:text-3xl font-extrabold text-gold-400">100%</p>
                    <p class="text-xs text-rose-100/75 mt-1">Terverifikasi Bebas Calo</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Personalized Tenant Quick Overview -->
    @if($tenantOverview)
        <section class="bg-gradient-to-r from-brand-50 via-gold-50/60 to-brand-50 border-b border-gold-200/80 py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl p-5 border border-gold-300/70 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $tenantOverview['user']->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($tenantOverview['user']->name) . '&background=881337&color=fde98a' }}" alt="{{ $tenantOverview['user']->name }}" class="w-12 h-12 rounded-full border-2 border-gold-500 object-cover">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-bold text-slate-900">Halo, {{ $tenantOverview['user']->name }} 👋</h3>
                                @if($tenantOverview['user']->isVerified())
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-gold-50 text-gold-800 border border-gold-300">
                                        <svg class="w-3 h-3 fill-current text-gold-600" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                        Penyewa Terverifikasi
                                    </span>
                                @else
                                    <a href="{{ route('kyc.index') }}" class="text-[11px] font-semibold text-gold-800 hover:text-brand-800 bg-gold-50 px-2 py-0.5 rounded-full border border-gold-300">
                                        ⚡ Dapatkan Centang Verifikasi (KYC)
                                    </a>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Akses cepat ke wishlist, chat pemilik, dan laporan kendala kontrakan Anda.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 w-full md:w-auto justify-end">
                        <a href="{{ route('favorites.index') }}" class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-stone-200 hover:border-brand-400 text-xs font-bold text-slate-700 hover:text-brand-700 shadow-sm transition-all">
                            <svg class="w-4 h-4 fill-brand-600 text-brand-600" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            <span>Wishlist ({{ $tenantOverview['wishlist_count'] }})</span>
                        </a>

                        <a href="{{ route('complaints.index') }}" class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-stone-200 hover:border-gold-400 text-xs font-bold text-slate-700 hover:text-gold-700 shadow-sm transition-all">
                            <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <span>Laporan ({{ $tenantOverview['complaints_count'] }})</span>
                        </a>

                        <a href="{{ route('chat.index') }}" class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-brand-700 hover:bg-brand-800 text-xs font-bold text-gold-100 shadow-sm transition-all">
                            <svg class="w-4 h-4 text-gold-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            <span>Chat</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Category Section -->
    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full border border-brand-200/80">Kategori Pilihan</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-950 mt-2">Pilih Tipe Hunian Idaman Anda</h2>
            </div>
            <a href="{{ route('properties.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-brand-700 hover:text-gold-700 transition-colors">
                <span>Lihat Semua Kontrakan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Tipe 1: Rumah Keluarga -->
            <a href="{{ route('properties.index', ['type' => 'rumah']) }}" class="group relative rounded-2xl p-6 bg-white border border-stone-200/90 hover:border-gold-500 shadow-sm hover:shadow-xl hover:shadow-brand-900/5 transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-700 border border-brand-100 flex items-center justify-center mb-4 group-hover:bg-brand-700 group-hover:text-gold-200 transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-700 transition-colors">Rumah Kontrakan</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">2-3 Kamar tidur, halaman atau carport, cocok untuk hunian keluarga.</p>
                <div class="mt-4 flex items-center text-xs font-bold text-brand-700 group-hover:text-gold-700 group-hover:translate-x-1 transition-all">
                    <span>Eksplor Rumah &rarr;</span>
                </div>
            </a>

            <!-- Tipe 2: Petakan Minimalis -->
            <a href="{{ route('properties.index', ['type' => 'petakan']) }}" class="group relative rounded-2xl p-6 bg-white border border-stone-200/90 hover:border-gold-500 shadow-sm hover:shadow-xl hover:shadow-brand-900/5 transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-gold-50 text-gold-700 border border-gold-200/80 flex items-center justify-center mb-4 group-hover:bg-gold-500 group-hover:text-brand-950 transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-700 transition-colors">Kontrakan Petakan</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Model 3 sekat praktis, kamar mandi dalam, harga sangat terjangkau.</p>
                <div class="mt-4 flex items-center text-xs font-bold text-gold-700 group-hover:text-brand-700 group-hover:translate-x-1 transition-all">
                    <span>Eksplor Petakan &rarr;</span>
                </div>
            </a>

            <!-- Tipe 3: Paviliun Mandiri -->
            <a href="{{ route('properties.index', ['type' => 'paviliun']) }}" class="group relative rounded-2xl p-6 bg-white border border-stone-200/90 hover:border-gold-500 shadow-sm hover:shadow-xl hover:shadow-brand-900/5 transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-brand-600 border border-rose-200 flex items-center justify-center mb-4 group-hover:bg-brand-800 group-hover:text-gold-300 transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-700 transition-colors">Paviliun Mandiri</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Privat dengan pintu sendiri, teras santai, dapur lengkap, dan AC.</p>
                <div class="mt-4 flex items-center text-xs font-bold text-brand-700 group-hover:text-gold-700 group-hover:translate-x-1 transition-all">
                    <span>Eksplor Paviliun &rarr;</span>
                </div>
            </a>

            <!-- Tipe 4: Kost Eksklusif -->
            <a href="{{ route('properties.index', ['type' => 'kost']) }}" class="group relative rounded-2xl p-6 bg-white border border-stone-200/90 hover:border-gold-500 shadow-sm hover:shadow-xl hover:shadow-brand-900/5 transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-gold-700 border border-amber-200 flex items-center justify-center mb-4 group-hover:bg-gradient-to-br group-hover:from-gold-400 group-hover:to-gold-600 group-hover:text-brand-950 transition-all duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-700 transition-colors">Kost Eksklusif</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Fasilitas kamar lengkap, WiFi kencang, dekat perkantoran & kampus.</p>
                <div class="mt-4 flex items-center text-xs font-bold text-gold-700 group-hover:text-brand-700 group-hover:translate-x-1 transition-all">
                    <span>Eksplor Kost &rarr;</span>
                </div>
            </a>
        </div>
    </section>

    <!-- Featured Properties Section -->
    <section class="py-14 bg-[#f3ece8] border-y border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-gold-800 bg-gold-100/90 px-3 py-1 rounded-full border border-gold-300">Paling Diminati</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-950 mt-2">Kontrakan Pilihan Unggulan</h2>
                    <p class="text-sm text-slate-600 mt-1">Unit rekomendasi dengan ulasan terbaik, fasilitas lengkap, dan lokasi sangat strategis.</p>
                </div>
                <a href="{{ route('properties.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white text-sm font-bold text-brand-900 hover:text-brand-700 border border-gold-300/70 rounded-xl shadow-sm hover:shadow transition-all">
                    <span>Lihat Semua ({{ $stats['properties_count'] }})</span>
                    <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <!-- Properties Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredProperties as $property)
                    <div class="bg-white rounded-2xl overflow-hidden border border-stone-200/90 hover:border-gold-500/80 shadow-sm hover:shadow-xl hover:shadow-brand-950/10 transition-all duration-300 flex flex-col group">
                        <!-- Image & Badges -->
                        <div class="relative h-56 overflow-hidden bg-stone-100">
                            <img src="{{ $property->main_image }}" alt="{{ $property->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-lg bg-brand-950/85 backdrop-blur text-gold-200 border border-gold-400/30 shadow-sm">
                                    {{ $property->property_type_label }}
                                </span>
                                @if($property->is_featured)
                                    <span class="px-2.5 py-1 text-[11px] font-extrabold rounded-lg bg-gradient-to-r from-gold-300 via-gold-400 to-gold-500 text-brand-950 shadow-sm flex items-center gap-1">
                                        <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        Unggulan
                                    </span>
                                @endif
                            </div>

                            <!-- Favorite Heart Toggle -->
                            @auth
                                <div class="absolute top-3 right-3 z-10">
                                    <form action="{{ route('favorites.toggle', $property) }}" method="POST">
                                        @csrf
                                        @php $isFav = $property->isFavoritedBy(auth()->user()); @endphp
                                        <button type="submit" class="p-2 rounded-full bg-white/90 backdrop-blur hover:bg-white text-slate-700 shadow-md transition-transform hover:scale-110" title="{{ $isFav ? 'Hapus dari Favorit' : 'Simpan ke Favorit' }}">
                                            <svg class="w-4 h-4 {{ $isFav ? 'fill-brand-600 text-brand-600' : 'fill-none text-slate-400 hover:text-brand-600' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                        </button>
                                    </form>
                                </div>
                            @endauth

                            <div class="absolute bottom-3 right-3">
                                @if($property->is_available)
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-600/95 backdrop-blur text-white shadow-sm">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-brand-700/95 backdrop-blur text-gold-100 shadow-sm">
                                        Penuh / Tersewa
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <!-- Location & Rating -->
                                <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
                                    <div class="flex items-center gap-1.5 text-slate-600 font-medium">
                                        <svg class="w-3.5 h-3.5 text-brand-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span>{{ $property->district ? $property->district . ', ' : '' }}{{ $property->city }}</span>
                                        @if($property->user && $property->user->isVerified())
                                            <svg class="w-3.5 h-3.5 text-gold-600 fill-current shrink-0" viewBox="0 0 20 20" title="Pemilik Terverifikasi (KTP/KYC Valid)"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-1 text-gold-600 font-bold">
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span>{{ $property->average_rating }}</span>
                                        <span class="text-slate-400 font-normal">({{ $property->reviews_count }})</span>
                                    </div>
                                </div>

                                <!-- Title -->
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-700 transition-colors line-clamp-1">
                                    <a href="{{ route('properties.show', $property->slug) }}">
                                        {{ $property->title }}
                                    </a>
                                </h3>

                                <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                    {{ $property->description }}
                                </p>

                                <!-- Specs Pills -->
                                <div class="mt-4 pt-3 border-t border-stone-100 flex items-center gap-4 text-xs font-semibold text-slate-600">
                                    <div class="flex items-center gap-1.5" title="{{ $property->bedrooms }} Kamar Tidur">
                                        <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                        <span>{{ $property->bedrooms }} KT</span>
                                    </div>
                                    <div class="flex items-center gap-1.5" title="{{ $property->bathrooms }} Kamar Mandi">
                                        <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>{{ $property->bathrooms }} KM</span>
                                    </div>
                                    @if($property->building_size)
                                        <div class="flex items-center gap-1.5" title="Luas {{ $property->building_size }} m2">
                                            <svg class="w-4 h-4 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                            <span>{{ $property->building_size }} m²</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Price & Button -->
                            <div class="mt-5 pt-3 border-t border-stone-100 flex items-center justify-between">
                                <div>
                                    <span class="block text-[11px] font-medium text-slate-400">Mulai dari</span>
                                    <span class="text-base font-extrabold text-brand-700">
                                        {{ $property->formatted_price_month }}
                                    </span>
                                    <span class="text-xs text-slate-400 font-normal">/ bln</span>
                                </div>

                                <a href="{{ route('properties.show', $property->slug) }}" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl text-xs font-bold text-gold-200 bg-brand-900 hover:bg-brand-700 border border-gold-500/30 transition-all shadow-sm">
                                    <span>Lihat Detail</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full border border-brand-200/80">Keunggulan Platform</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-950 mt-2">Sewa Kontrakan Jadi Jauh Lebih Mudah</h2>
            <p class="text-sm text-slate-600 mt-2">Kami merancang pengalaman menyewa rumah dan kontrakan yang aman, jelas, dan tanpa ribet.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-8 rounded-2xl bg-white border border-stone-200/90 hover:border-gold-400/80 shadow-sm hover:shadow-lg transition-all text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-brand-50 to-gold-50 text-brand-700 border border-gold-200/70 flex items-center justify-center mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Tanpa Calo & Perantara</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Terhubung langsung dengan pemilik properti asli. Bebas markup harga dari pihak ketiga dan transaksi jauh lebih transparan.
                </p>
            </div>

            <div class="p-8 rounded-2xl bg-white border border-stone-200/90 hover:border-gold-400/80 shadow-sm hover:shadow-lg transition-all text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-gold-50 to-amber-50 text-gold-700 border border-gold-300/70 flex items-center justify-center mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Rincian Biaya Transparan</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Kalkulasi biaya sewa, durasi bulan, hingga deposit jaminan tertera detail di awal tanpa ada biaya siluman saat check-in.
                </p>
            </div>

            <div class="p-8 rounded-2xl bg-white border border-stone-200/90 hover:border-gold-400/80 shadow-sm hover:shadow-lg transition-all text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-brand-50 to-rose-50 text-brand-700 border border-brand-200/70 flex items-center justify-center mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Booking & Invoice Instan</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Ajukan sewa langsung secara online, upload bukti bayar, dan dapatkan invoice digital sebagai tanda bukti sah sewa menyewa.
                </p>
            </div>
        </div>
    </section>

    <!-- New Tenant & Communication Highlights Section -->
    <section class="py-16 bg-gradient-to-b from-[#f4eeea] to-[#faf7f5] border-t border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-wider text-gold-800 bg-gold-100 px-3 py-1 rounded-full border border-gold-300">Fitur Baru & Interaktif</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-950 mt-2">Komunikasi Lancar, Kenyamanan Maksimal</h2>
                <p class="text-sm text-slate-600 mt-2">Semua kebutuhan sewa menyewa kini terintegrasi langsung dalam aplikasi tanpa perlu repot.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Feature 1: Laporan Masalah -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/90 hover:border-gold-400 shadow-sm hover:shadow-md transition-all">
                    <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-700 border border-brand-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Laporan Kerusakan & Komplain</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        AC rusak, kran bocor, atau atap merembes? Lapor langsung lengkap dengan foto, pantau status perbaikan real-time hingga selesai.
                    </p>
                    <a href="{{ route('complaints.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand-700 mt-4 hover:underline">
                        <span>Pusat Laporan</span> &rarr;
                    </a>
                </div>

                <!-- Feature 2: In-App Chat -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/90 hover:border-gold-400 shadow-sm hover:shadow-md transition-all">
                    <div class="w-12 h-12 rounded-xl bg-gold-50 text-gold-700 border border-gold-200 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Chat Langsung Real-Time</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Tanya jawab seputar aturan jam malam, parkir, dan lingkungan kontrakan langsung di aplikasi tanpa membagikan kontak pribadi.
                    </p>
                    <a href="{{ route('chat.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-gold-700 mt-4 hover:underline">
                        <span>Buka Obrolan</span> &rarr;
                    </a>
                </div>

                <!-- Feature 3: Balas Ulasan -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/90 hover:border-gold-400 shadow-sm hover:shadow-md transition-all">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-gold-700 border border-amber-200 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Balasan Pemilik Properti</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Transparansi ulasan dua arah. Pemilik kontrakan dapat menanggapi saran dan ulasan penyewa untuk meningkatkan rasa percaya calon penyewa.
                    </p>
                    <a href="{{ route('properties.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand-700 mt-4 hover:underline">
                        <span>Lihat Ulasan</span> &rarr;
                    </a>
                </div>

                <!-- Feature 4: Wishlist & Komparasi -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200/90 hover:border-gold-400 shadow-sm hover:shadow-md transition-all">
                    <div class="w-12 h-12 rounded-xl bg-rose-50 text-brand-700 border border-rose-200 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Wishlist & Komparasi Unit</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Tandai beberapa kontrakan favorit dengan tombol hati, lalu bandingkan harga sewa, ukuran kamar, dan fasilitas dalam satu tabel praktis.
                    </p>
                    <a href="{{ route('favorites.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-gold-700 mt-4 hover:underline">
                        <span>Wishlist & Komparasi</span> &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-velvet-burgundy text-white border-y border-gold-500/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-gold-300 bg-gold-500/10 px-3 py-1 rounded-full border border-gold-400/30">Ulasan Nyata</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white mt-2">Apa Kata Mereka yang Sudah Menyewa?</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($testimonials as $testi)
                    <div class="p-6 rounded-2xl bg-white/[0.05] backdrop-blur border border-gold-400/20 hover:border-gold-400/45 transition-colors flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-1 text-gold-400 mb-3">
                                @for($i = 0; $i < $testi->rating; $i++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <p class="text-sm text-rose-100/85 italic leading-relaxed">
                                "{{ $testi->comment }}"
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-gold-500/20 flex items-center gap-3">
                            <img src="{{ $testi->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($testi->user->name) . '&background=881337&color=fde98a' }}" alt="{{ $testi->user->name }}" class="w-10 h-10 rounded-full object-cover border border-gold-400/50">
                            <div>
                                <p class="text-sm font-bold text-white">{{ $testi->user->name }}</p>
                                <p class="text-xs text-gold-300">{{ $testi->property->title }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Owner CTA Banner -->
    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl bg-gradient-to-r from-brand-900 via-brand-800 to-brand-950 border border-gold-400/35 p-8 sm:p-14 overflow-hidden shadow-2xl shadow-brand-950/20 text-white flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-gold-500/15 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -left-20 -top-20 w-64 h-64 bg-brand-500/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="max-w-2xl space-y-4 relative">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-gold-500/15 backdrop-blur text-gold-300 border border-gold-400/30">Khusus Pemilik Kontrakan</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                    Punya Rumah atau Petakan Kosong? <br>
                    <span class="text-gold-300">Sewakan Sekarang &amp; Temukan Penyewa Tepat!</span>
                </h2>
                <p class="text-sm sm:text-base text-rose-100/80 leading-relaxed">
                    Kelola ketersediaan kontrakan, terima uang sewa tepat waktu, dan pantau calon penyewa lewat dashboard pemilik yang praktis.
                </p>
            </div>

            <div class="shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto relative">
                <a href="{{ route('properties.index') }}" class="btn-gold-luxury px-6 py-3.5 font-extrabold rounded-xl text-center shadow-lg hover:scale-105">
                    Mulai Jelajah Kontrakan
                </a>
                <a href="{{ route('quick-login', 'pemilik') }}" class="px-6 py-3.5 bg-white/10 hover:bg-white/15 border border-gold-400/35 text-gold-200 font-bold rounded-xl text-center backdrop-blur transition-all">
                    Demo Panel Pemilik
                </a>
            </div>
        </div>
    </section>
@endsection
