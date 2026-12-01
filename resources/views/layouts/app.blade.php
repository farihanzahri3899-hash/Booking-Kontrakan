<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#faf7f5]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sewa Kontrakan Nyaman & Terpercaya') - {{ config('app.name', 'Booking Kontrakan') }}</title>

    <!-- Google Fonts: Plus Jakarta Sans & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['"Playfair Display"', 'Georgia', 'serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fdf2f4',
                            100: '#fce7eb',
                            200: '#f9d0d9',
                            300: '#f4a9ba',
                            400: '#e97693',
                            500: '#b91c48',
                            600: '#881337',
                            700: '#700e2c',
                            800: '#590b23',
                            900: '#43071a',
                            950: '#28030f',
                        },
                        gold: {
                            50: '#fefce8',
                            100: '#fef7c3',
                            200: '#fde98a',
                            300: '#fbd54d',
                            400: '#f0bc24',
                            500: '#d4af37',
                            600: '#b58918',
                            700: '#8f6512',
                            800: '#755016',
                            900: '#634218',
                            950: '#382209',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Royal Burgundy & Gold Custom Accents */
        .bg-velvet-burgundy {
            background: radial-gradient(circle at 85% 15%, rgba(212, 175, 55, 0.16), transparent 45%),
                        radial-gradient(circle at 15% 85%, rgba(185, 28, 72, 0.25), transparent 50%),
                        linear-gradient(135deg, #28030f 0%, #590b23 48%, #1c020a 100%);
        }
        .btn-gold-luxury {
            background: linear-gradient(135deg, #fbd54d 0%, #d4af37 52%, #b58918 100%);
            color: #28030f;
            transition: all 0.25s ease;
        }
        .btn-gold-luxury:hover {
            background: linear-gradient(135deg, #fde98a 0%, #f0bc24 50%, #d4af37 100%);
            box-shadow: 0 10px 25px -5px rgba(212, 175, 55, 0.45);
        }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f5efec; }
        ::-webkit-scrollbar-thumb { background: #b58918; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #881337; }
    </style>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased bg-[#faf7f5] selection:bg-brand-700 selection:text-gold-200">

    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-gradient-to-r from-brand-950 via-brand-900 to-brand-950 backdrop-blur-md border-t-2 border-t-gold-500 border-b border-gold-500/25 transition-all shadow-lg shadow-brand-950/20" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Logo -->
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-gold-300 via-gold-500 to-gold-600 flex items-center justify-center text-brand-950 shadow-lg shadow-gold-500/25 ring-1 ring-gold-200/60 group-hover:scale-105 transition-transform duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xl font-extrabold tracking-tight text-white flex items-center gap-0.5">
                                Kontrakan<span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-200 via-gold-400 to-gold-300">ID</span>
                            </span>
                            <span class="block text-[11px] font-medium text-gold-200/80 -mt-0.5">Hunian Nyaman & Elegan</span>
                        </div>
                    </a>

                    <!-- Navigation Links -->
                    <nav class="hidden md:flex items-center gap-1.5">
                        <a href="{{ route('home') }}" class="px-3.5 py-2 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('home') ? 'text-gold-300 bg-white/10 border border-gold-400/30 shadow-inner' : 'text-rose-100/85 hover:text-gold-200 hover:bg-white/10' }}">
                            Beranda
                        </a>
                        <a href="{{ route('properties.index') }}" class="px-3.5 py-2 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('properties.*') ? 'text-gold-300 bg-white/10 border border-gold-400/30 shadow-inner' : 'text-rose-100/85 hover:text-gold-200 hover:bg-white/10' }}">
                            Jelajah Kontrakan
                        </a>
                    </nav>
                </div>

                <!-- Right Menu: Auth / Actions -->
                <div class="hidden md:flex items-center gap-2 lg:gap-3">
                    @auth
                        <!-- Wishlist / Favorit Button -->
                        <a href="{{ route('favorites.index') }}" class="relative p-2 text-rose-100/85 hover:text-gold-300 hover:bg-white/10 rounded-xl transition-colors" title="Daftar Favorit Saya">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            @if(!empty($navbarFavoritesCount) && $navbarFavoritesCount > 0)
                                <span class="absolute top-1 right-1 flex items-center justify-center rounded-full h-4 w-4 bg-gold-400 text-[10px] font-extrabold text-brand-950 leading-none shadow-sm">
                                    {{ $navbarFavoritesCount > 9 ? '9+' : $navbarFavoritesCount }}
                                </span>
                            @endif
                        </a>

                        <!-- In-App Chat Button -->
                        <a href="{{ route('chat.index') }}" class="relative p-2 text-rose-100/85 hover:text-gold-300 hover:bg-white/10 rounded-xl transition-colors" title="Pesan / Chat Langsung">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            @if(!empty($navbarUnreadMessagesCount) && $navbarUnreadMessagesCount > 0)
                                <span class="absolute top-1 right-1 flex items-center justify-center rounded-full h-4 w-4 bg-gold-400 text-[10px] font-extrabold text-brand-950 leading-none shadow-sm">
                                    {{ $navbarUnreadMessagesCount > 9 ? '9+' : $navbarUnreadMessagesCount }}
                                </span>
                            @endif
                        </a>

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-sm font-bold text-gold-300 bg-gold-500/15 hover:bg-gold-500/25 rounded-xl transition-colors border border-gold-400/40">
                                <svg class="w-4 h-4 text-gold-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span>Panel Admin</span>
                            </a>
                        @elseif(auth()->user()->isOwner())
                            <a href="{{ route('owner.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-sm font-bold text-gold-200 bg-white/10 hover:bg-white/15 rounded-xl transition-colors border border-gold-400/30">
                                <svg class="w-4 h-4 text-gold-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                </svg>
                                <span>Panel Pemilik</span>
                            </a>
                        @endif

                        @if(auth()->user()->isOwnerOrAdmin())

                            <!-- Notification Bell Dropdown -->
                            <div class="relative" x-data="{ notifOpen: false }" @click.outside="notifOpen = false">
                                <button @click="notifOpen = !notifOpen" type="button" class="relative p-2 text-rose-100/85 hover:text-gold-300 hover:bg-white/10 rounded-xl transition-colors focus:outline-none" aria-label="Notifikasi">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                    @if(!empty($navbarUnreadNotificationsCount) && $navbarUnreadNotificationsCount > 0)
                                        <span class="absolute top-1 right-1 flex h-4 w-4">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-gold-300 opacity-75"></span>
                                            <span class="relative inline-flex items-center justify-center rounded-full h-4 w-4 bg-gold-400 text-[10px] font-extrabold text-brand-950 leading-none">
                                                {{ $navbarUnreadNotificationsCount > 9 ? '9+' : $navbarUnreadNotificationsCount }}
                                            </span>
                                        </span>
                                    @endif
                                </button>

                                <!-- Dropdown Panel -->
                                <div x-show="notifOpen" x-cloak 
                                     x-transition:enter="transition ease-out duration-150" 
                                     x-transition:enter-start="transform opacity-0 scale-95" 
                                     x-transition:enter-end="transform opacity-100 scale-100" 
                                     x-transition:leave="transition ease-in duration-100" 
                                     x-transition:leave-start="transform opacity-100 scale-100" 
                                     x-transition:leave-end="transform opacity-0 scale-95" 
                                     class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white shadow-2xl ring-1 ring-brand-900/10 border border-gold-200/60 divide-y divide-stone-100 py-1 z-50">
                                    
                                    <!-- Header -->
                                    <div class="px-4 py-3 flex items-center justify-between bg-gradient-to-r from-brand-50/60 to-gold-50/40 rounded-t-2xl">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-bold text-slate-900">Notifikasi Pemilik</span>
                                            @if(!empty($navbarUnreadNotificationsCount) && $navbarUnreadNotificationsCount > 0)
                                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-brand-100 text-brand-700 border border-brand-200">
                                                    {{ $navbarUnreadNotificationsCount }} baru
                                                </span>
                                            @endif
                                        </div>
                                        @if(!empty($navbarUnreadNotificationsCount) && $navbarUnreadNotificationsCount > 0)
                                            <form action="{{ route('owner.notifications.read-all') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="text-xs text-brand-700 hover:text-brand-800 font-semibold hover:underline">
                                                    Tandai dibaca
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    <!-- Recent Notifications List -->
                                    <div class="max-h-80 overflow-y-auto divide-y divide-stone-100">
                                        @forelse($navbarRecentNotifications ?? [] as $navNotif)
                                            @php
                                                $nData = $navNotif->data;
                                                $isNavUnread = is_null($navNotif->read_at);
                                                $nType = $nData['property_type'] ?? 'rumah';
                                                $typeBadgeClass = match($nType) {
                                                    'rumah' => 'bg-brand-50 text-brand-700 border-brand-200',
                                                    'kost' => 'bg-gold-50 text-gold-800 border-gold-300',
                                                    'petakan' => 'bg-amber-50 text-amber-800 border-amber-200',
                                                    'paviliun' => 'bg-rose-50 text-rose-700 border-rose-200',
                                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                                };
                                            @endphp
                                            <a href="{{ route('owner.notifications.read-redirect', $navNotif->id) }}" class="block px-4 py-3 hover:bg-brand-50/40 transition-colors {{ $isNavUnread ? 'bg-gold-50/40' : '' }}">
                                                <div class="flex items-start gap-3">
                                                    <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <div class="flex items-center gap-1.5 mb-1">
                                                            <span class="inline-block px-1.5 py-0.2 rounded text-[10px] font-bold border {{ $typeBadgeClass }}">
                                                                {{ $nData['property_type_label'] ?? 'Kontrakan' }}
                                                            </span>
                                                            @if($isNavUnread)
                                                                <span class="w-2 h-2 rounded-full bg-brand-600"></span>
                                                            @endif
                                                            <span class="text-[10px] text-slate-500 ml-auto">{{ $navNotif->created_at->diffForHumans() }}</span>
                                                        </div>
                                                        <p class="text-xs font-semibold text-slate-900 truncate">
                                                            {{ $nData['property_title'] ?? ($nData['title'] ?? 'Kontrakan') }}
                                                        </p>
                                                        <p class="text-[11px] text-slate-600 truncate mt-0.5">
                                                            {{ $nData['tenant_name'] ?? 'Sistem' }} @if(!empty($nData['formatted_grand_total'])) &bull; {{ $nData['formatted_grand_total'] }} @endif
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        @empty
                                            <div class="px-4 py-8 text-center text-xs text-slate-600">
                                                <svg class="w-8 h-8 text-slate-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                                Belum ada notifikasi pesanan baru.
                                            </div>
                                        @endforelse
                                    </div>

                                    <!-- Footer Link -->
                                    <div class="p-2 text-center bg-stone-50/80 rounded-b-2xl">
                                        <a href="{{ route('owner.notifications.index') }}" class="block py-1.5 text-xs font-bold text-brand-700 hover:text-brand-800 transition-colors">
                                            Buka Pusat Notifikasi &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('bookings.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 text-sm font-semibold text-rose-100/90 hover:text-gold-300 hover:bg-white/10 rounded-xl transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                </svg>
                                <span>Pesanan Saya</span>
                            </a>
                        @endif

                        <!-- User Profile Dropdown -->
                        <div class="relative ml-2" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = !open" type="button" class="flex items-center gap-2.5 p-1.5 pl-3 rounded-full border border-gold-400/30 bg-white/5 hover:border-gold-400/60 hover:bg-white/10 transition-all">
                                <div class="text-left hidden lg:block">
                                    <div class="flex items-center gap-1">
                                        <p class="text-xs font-bold text-white leading-tight">{{ auth()->user()->name }}</p>
                                        @if(auth()->user()->isVerified())
                                            <span class="text-gold-300" title="Akun Terverifikasi (KYC)">
                                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-[10px] font-medium text-gold-300/85 capitalize">{{ auth()->user()->role }}</p>
                                </div>
                                <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=881337&color=fde98a' }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover border border-gold-400/60">
                                <svg class="w-4 h-4 text-gold-300 pr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 mt-2 w-64 rounded-2xl bg-white shadow-2xl ring-1 ring-brand-900/10 border border-gold-200/70 divide-y divide-stone-100 py-1 z-50">
                                <div class="px-4 py-3 bg-gradient-to-r from-brand-50/50 to-gold-50/40 rounded-t-2xl">
                                    <div class="flex items-center justify-between mb-1">
                                        <p class="text-xs text-slate-600">Masuk sebagai</p>
                                        @if(auth()->user()->isVerified())
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-gold-800 bg-gold-100 px-1.5 py-0.5 rounded border border-gold-300">
                                                <svg class="w-3 h-3 text-gold-600 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                Verified
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-slate-600 truncate">{{ auth()->user()->email }}</p>
                                </div>

                                <div class="py-1">
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-brand-800 bg-brand-50/70 hover:bg-brand-50 font-bold">
                                            <svg class="w-4 h-4 text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                            Dashboard Admin
                                        </a>
                                        <a href="{{ route('admin.kyc.index') }}" class="flex items-center justify-between px-4 py-2 text-sm text-slate-700 hover:bg-brand-50/50 hover:text-brand-700 font-medium">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                                <span>Verifikasi KYC Pengguna</span>
                                            </div>
                                        </a>
                                    @endif

                                    @if(auth()->user()->isOwnerOrAdmin())
                                        <a href="{{ route('owner.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50/50 hover:text-brand-700 font-medium">
                                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                            Dashboard Pemilik
                                        </a>
                                        <a href="{{ route('owner.properties.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50/50 hover:text-brand-700 font-medium">
                                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            Kelola Kontrakan
                                        </a>
                                        <a href="{{ route('owner.bookings.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50/50 hover:text-brand-700 font-medium">
                                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                            Permohonan Booking
                                        </a>
                                        <a href="{{ route('owner.complaints.index') }}" class="flex items-center justify-between px-4 py-2 text-sm text-slate-700 hover:bg-brand-50/50 hover:text-brand-700 font-medium">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                <span>Laporan Kendala Penyewa</span>
                                            </div>
                                            @if(!empty($navbarPendingComplaintsCount) && $navbarPendingComplaintsCount > 0)
                                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-gold-500 text-brand-950 leading-none">
                                                    {{ $navbarPendingComplaintsCount }}
                                                </span>
                                            @endif
                                        </a>
                                        <a href="{{ route('owner.notifications.index') }}" class="flex items-center justify-between px-4 py-2 text-sm text-slate-700 hover:bg-brand-50/50 hover:text-brand-700 font-medium">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                                <span>Pusat Notifikasi</span>
                                            </div>
                                            @if(!empty($navbarUnreadNotificationsCount) && $navbarUnreadNotificationsCount > 0)
                                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-brand-600 text-white leading-none">
                                                    {{ $navbarUnreadNotificationsCount }}
                                                </span>
                                            @endif
                                        </a>
                                    @else
                                        <a href="{{ route('bookings.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50/50 hover:text-brand-700 font-medium">
                                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                            Riwayat Booking Saya
                                        </a>
                                        <a href="{{ route('favorites.index') }}" class="flex items-center justify-between px-4 py-2 text-sm text-slate-700 hover:bg-brand-50/50 hover:text-brand-700 font-medium">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                                <span>Favorit Saya</span>
                                            </div>
                                            @if(!empty($navbarFavoritesCount) && $navbarFavoritesCount > 0)
                                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-brand-50 text-brand-700 border border-brand-200">
                                                    {{ $navbarFavoritesCount }}
                                                </span>
                                            @endif
                                        </a>
                                        <a href="{{ route('complaints.index') }}" class="flex items-center justify-between px-4 py-2 text-sm text-slate-700 hover:bg-brand-50/50 hover:text-brand-700 font-medium">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                <span>Laporan Kendala Saya</span>
                                            </div>
                                            @if(!empty($navbarPendingComplaintsCount) && $navbarPendingComplaintsCount > 0)
                                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-gold-500 text-brand-950 leading-none">
                                                    {{ $navbarPendingComplaintsCount }}
                                                </span>
                                            @endif
                                        </a>
                                    @endif

                                    <a href="{{ route('chat.index') }}" class="flex items-center justify-between px-4 py-2 text-sm text-slate-700 hover:bg-brand-50/50 hover:text-brand-700 font-medium">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                            <span>Pesan & Chat</span>
                                        </div>
                                        @if(!empty($navbarUnreadMessagesCount) && $navbarUnreadMessagesCount > 0)
                                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-brand-600 text-white leading-none">
                                                {{ $navbarUnreadMessagesCount }}
                                            </span>
                                        @endif
                                    </a>

                                    <a href="{{ route('kyc.index') }}" class="flex items-center justify-between px-4 py-2 text-sm text-slate-700 hover:bg-brand-50/50 hover:text-brand-700 font-medium">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                            <span>Verifikasi Identitas</span>
                                        </div>
                                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded border {{ auth()->user()->kyc_status_badge_class }}">
                                            {{ auth()->user()->isVerified() ? 'Verified' : (auth()->user()->isKycPending() ? 'Pending' : 'Unverified') }}
                                        </span>
                                    </a>

                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-brand-50/50 hover:text-brand-700 font-medium">
                                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        Pengaturan Profil
                                    </a>
                                </div>

                                <div class="py-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-rose-700 hover:bg-rose-50 font-medium">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-rose-100 hover:text-gold-300 rounded-xl hover:bg-white/5 transition-colors">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="btn-gold-luxury inline-flex items-center justify-center px-5 py-2 text-sm font-extrabold rounded-xl shadow-md shadow-gold-500/20 hover:scale-[1.02]">
                                Daftar Akun
                            </a>
                        </div>
                    @endauth
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="p-2 text-gold-200 hover:text-gold-300 rounded-lg hover:bg-white/10 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div x-show="mobileMenuOpen" x-cloak x-transition class="md:hidden border-t border-gold-500/20 bg-brand-950 px-4 pt-3 pb-6 space-y-3 text-rose-100">
            <div class="space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-base font-semibold rounded-lg {{ request()->routeIs('home') ? 'bg-white/10 text-gold-300 border border-gold-500/30' : 'text-rose-100/80 hover:bg-white/5' }}">
                    Beranda
                </a>
                <a href="{{ route('properties.index') }}" class="block px-3 py-2 text-base font-semibold rounded-lg {{ request()->routeIs('properties.*') ? 'bg-white/10 text-gold-300 border border-gold-500/30' : 'text-rose-100/80 hover:bg-white/5' }}">
                    Jelajah Kontrakan
                </a>
            </div>

            <div class="pt-3 border-t border-gold-500/20">
                @auth
                    <div class="flex items-center gap-3 px-3 py-2">
                        <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=881337&color=fde98a' }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover border border-gold-400/60">
                        <div>
                            <p class="text-sm font-bold text-white leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gold-300/80 capitalize">{{ auth()->user()->role }}</p>
                        </div>
                    </div>

                    <div class="mt-2 space-y-1">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm font-bold text-gold-300 bg-gold-500/15 hover:bg-gold-500/25 rounded-lg">
                                Dashboard Administrator
                            </a>
                            <a href="{{ route('admin.kyc.index') }}" class="block px-3 py-2 text-sm font-medium text-rose-100/90 hover:bg-white/5 rounded-lg">
                                Verifikasi KYC Pengguna
                            </a>
                        @endif

                        @if(auth()->user()->isOwnerOrAdmin())
                            <a href="{{ route('owner.dashboard') }}" class="block px-3 py-2 text-sm font-medium text-rose-100/90 hover:bg-white/5 rounded-lg">
                                Dashboard Pemilik
                            </a>
                            <a href="{{ route('owner.properties.index') }}" class="block px-3 py-2 text-sm font-medium text-rose-100/90 hover:bg-white/5 rounded-lg">
                                Kelola Kontrakan
                            </a>
                            <a href="{{ route('owner.bookings.index') }}" class="block px-3 py-2 text-sm font-medium text-rose-100/90 hover:bg-white/5 rounded-lg">
                                Permohonan Booking
                            </a>
                            <a href="{{ route('owner.complaints.index') }}" class="flex items-center justify-between px-3 py-2 text-sm font-medium text-rose-100/90 hover:bg-white/5 rounded-lg">
                                <span>Laporan Kendala Penyewa</span>
                                @if(!empty($navbarPendingComplaintsCount) && $navbarPendingComplaintsCount > 0)
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-gold-500 text-brand-950">
                                        {{ $navbarPendingComplaintsCount }}
                                    </span>
                                @endif
                            </a>
                            <a href="{{ route('owner.notifications.index') }}" class="flex items-center justify-between px-3 py-2 text-sm font-medium text-rose-100/90 hover:bg-white/5 rounded-lg">
                                <span>Pusat Notifikasi</span>
                                @if(!empty($navbarUnreadNotificationsCount) && $navbarUnreadNotificationsCount > 0)
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-gold-400 text-brand-950">
                                        {{ $navbarUnreadNotificationsCount }} Baru
                                    </span>
                                @endif
                            </a>
                        @else
                            <a href="{{ route('bookings.index') }}" class="block px-3 py-2 text-sm font-medium text-rose-100/90 hover:bg-white/5 rounded-lg">
                                Pesanan Saya
                            </a>
                            <a href="{{ route('favorites.index') }}" class="flex items-center justify-between px-3 py-2 text-sm font-medium text-rose-100/90 hover:bg-white/5 rounded-lg">
                                <span>Favorit Saya</span>
                                @if(!empty($navbarFavoritesCount) && $navbarFavoritesCount > 0)
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-gold-500 text-brand-950">
                                        {{ $navbarFavoritesCount }}
                                    </span>
                                @endif
                            </a>
                            <a href="{{ route('complaints.index') }}" class="block px-3 py-2 text-sm font-medium text-rose-100/90 hover:bg-white/5 rounded-lg">
                                Laporan Kendala Saya
                            </a>
                        @endif

                        <a href="{{ route('chat.index') }}" class="flex items-center justify-between px-3 py-2 text-sm font-medium text-rose-100/90 hover:bg-white/5 rounded-lg">
                            <span>Pesan & Chat</span>
                            @if(!empty($navbarUnreadMessagesCount) && $navbarUnreadMessagesCount > 0)
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-gold-400 text-brand-950">
                                    {{ $navbarUnreadMessagesCount }}
                                </span>
                            @endif
                        </a>

                        <a href="{{ route('kyc.index') }}" class="flex items-center justify-between px-3 py-2 text-sm font-medium text-rose-100/90 hover:bg-white/5 rounded-lg">
                            <span>Verifikasi Identitas</span>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded {{ auth()->user()->isVerified() ? 'text-brand-950 bg-gold-300' : 'text-rose-200 bg-white/10' }}">
                                {{ auth()->user()->isVerified() ? 'Verified' : 'Belum Verifikasi' }}
                            </span>
                        </a>

                        <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm font-medium text-rose-100/90 hover:bg-white/5 rounded-lg">
                            Pengaturan Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="pt-2">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 text-sm font-medium text-rose-300 hover:bg-white/5 rounded-lg">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-2 pt-2">
                        <a href="{{ route('login') }}" class="w-full text-center py-2.5 text-sm font-semibold text-rose-100 bg-white/10 hover:bg-white/15 rounded-lg transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn-gold-luxury w-full text-center py-2.5 text-sm font-extrabold rounded-lg shadow-sm">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Global Alert Notifications -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition class="flex items-center justify-between p-4 mb-4 text-emerald-800 bg-emerald-50 rounded-xl border border-emerald-200 shadow-sm" role="alert">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
                <button @click="show = false" type="button" class="text-emerald-500 hover:text-emerald-800 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition class="flex items-center justify-between p-4 mb-4 text-rose-800 bg-rose-50 rounded-xl border border-rose-200 shadow-sm" role="alert">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-rose-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
                <button @click="show = false" type="button" class="text-rose-500 hover:text-rose-800 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @if (session('info'))
            <div x-data="{ show: true }" x-show="show" x-transition class="flex items-center justify-between p-4 mb-4 text-blue-800 bg-blue-50 rounded-xl border border-blue-200 shadow-sm" role="alert">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium">{{ session('info') }}</p>
                </div>
                <button @click="show = false" type="button" class="text-blue-500 hover:text-blue-800 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div x-data="{ show: true }" x-show="show" x-transition class="p-4 mb-4 text-rose-800 bg-rose-50 rounded-xl border border-rose-200 shadow-sm" role="alert">
                <div class="flex items-start justify-between">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-rose-100 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-rose-900">Perhatikan beberapa hal berikut:</p>
                            <ul class="mt-1 list-disc list-inside text-xs text-rose-700 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button @click="show = false" type="button" class="text-rose-500 hover:text-rose-800 p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-b from-brand-950 to-[#140208] text-rose-100/80 pt-16 pb-12 border-t border-gold-500/30 mt-20 relative overflow-hidden">
        <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-gold-400/60 to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <!-- Col 1: Brand & About -->
                <div class="md:col-span-1 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gold-300 via-gold-500 to-gold-600 flex items-center justify-center text-brand-950 shadow-md shadow-gold-500/20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <span class="text-xl font-extrabold tracking-tight text-white">
                            Kontrakan<span class="text-gold-400">ID</span>
                        </span>
                    </div>
                    <p class="text-sm text-rose-100/70 leading-relaxed">
                        Platform pencarian dan booking kontrakan terpercaya di Indonesia. Transaksi aman, foto terverifikasi, langsung terhubung dengan pemilik.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gold-500/10 text-gold-300 border border-gold-400/30">
                            <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                            Layanan Aktif 24/7
                        </span>
                    </div>
                </div>

                <!-- Col 2: Kota Populer -->
                <div>
                    <h4 class="text-sm font-bold text-gold-300 uppercase tracking-wider mb-4">Kota Populer</h4>
                    <ul class="space-y-2.5 text-sm text-rose-100/70">
                        <li><a href="{{ route('properties.index', ['city' => 'Jakarta Selatan']) }}" class="hover:text-gold-300 transition-colors">Kontrakan Jakarta Selatan</a></li>
                        <li><a href="{{ route('properties.index', ['city' => 'Bandung']) }}" class="hover:text-gold-300 transition-colors">Kontrakan Bandung</a></li>
                        <li><a href="{{ route('properties.index', ['city' => 'Yogyakarta']) }}" class="hover:text-gold-300 transition-colors">Kontrakan Yogyakarta</a></li>
                        <li><a href="{{ route('properties.index', ['city' => 'Surabaya']) }}" class="hover:text-gold-300 transition-colors">Kontrakan Surabaya</a></li>
                        <li><a href="{{ route('properties.index', ['city' => 'Depok']) }}" class="hover:text-gold-300 transition-colors">Kontrakan Depok</a></li>
                        <li><a href="{{ route('properties.index', ['city' => 'Malang']) }}" class="hover:text-gold-300 transition-colors">Kontrakan Malang</a></li>
                    </ul>
                </div>

                <!-- Col 3: Tipe Kontrakan -->
                <div>
                    <h4 class="text-sm font-bold text-gold-300 uppercase tracking-wider mb-4">Tipe Kontrakan</h4>
                    <ul class="space-y-2.5 text-sm text-rose-100/70">
                        <li><a href="{{ route('properties.index', ['type' => 'rumah']) }}" class="hover:text-gold-300 transition-colors">Rumah Kontrakan Keluarga</a></li>
                        <li><a href="{{ route('properties.index', ['type' => 'petakan']) }}" class="hover:text-gold-300 transition-colors">Kontrakan Petakan 3 Sekat</a></li>
                        <li><a href="{{ route('properties.index', ['type' => 'paviliun']) }}" class="hover:text-gold-300 transition-colors">Paviliun Mandiri Nyaman</a></li>
                        <li><a href="{{ route('properties.index', ['type' => 'kost']) }}" class="hover:text-gold-300 transition-colors">Kost Eksklusif & Kamar Sewa</a></li>
                    </ul>
                </div>

                <!-- Col 4: Bantuan & Hubungi Kami -->
                <div>
                    <h4 class="text-sm font-bold text-gold-300 uppercase tracking-wider mb-4">Pusat Bantuan</h4>
                    <ul class="space-y-3 text-sm text-rose-100/70">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>WhatsApp CS: 0812-8912-3456</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>Email: bantuan@kontrakan.id</span>
                        </li>
                        <li class="pt-2">
                            <a href="{{ route('quick-login', 'pemilik') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-gold-300 hover:text-gold-200">
                                <span>Demo Login Pemilik &rarr;</span>
                            </a>
                            <br>
                            <a href="{{ route('quick-login', 'penyewa') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-gold-300 hover:text-gold-200 mt-1">
                                <span>Demo Login Penyewa &rarr;</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-gold-500/20 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-rose-100/50">
                <p>&copy; {{ date('Y') }} KontrakanID. Hak Cipta Dilindungi Undang-Undang.</p>
                <div class="flex items-center gap-6">
                    <span class="hover:text-gold-300 cursor-pointer transition-colors">Syarat & Ketentuan</span>
                    <span class="hover:text-gold-300 cursor-pointer transition-colors">Kebijakan Privasi</span>
                    <span class="hover:text-gold-300 cursor-pointer transition-colors">Panduan Keamanan</span>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
