<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Mobile Standalone & Fullscreen Meta Tags -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Haimob Jabar">
    <meta name="theme-color" content="#0d9488">
    <link rel="manifest" href="{{ asset('manifest.json') }}">

    <title>{{ isset($title) && $title ? $title . ' - Haimob Dinkes Jabar' : 'Haimob - Dinas Kesehatan Provinsi Jawa Barat' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans (Non-blocking with robust native fallback) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    </noscript>

    <!-- Tailwind CSS (CDN for development) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'Roboto', 'Helvetica', 'Arial', 'sans-serif'],
                    },
                    colors: {
                        teal: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                        },
                        emerald: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                        }
                    },
                    boxShadow: {
                        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02)',
                        'card': '0 4px 20px -2px rgba(13, 148, 136, 0.08), 0 2px 6px -1px rgba(0, 0, 0, 0.04)',
                        'glow': '0 0 25px -5px rgba(20, 184, 166, 0.4)',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.97);
            border: 1px solid rgba(226, 232, 240, 0.85);
        }
        /* Custom Modern Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    @livewireStyles
</head>
<body class="bg-slate-50/70 text-slate-800 antialiased h-screen flex overflow-hidden selection:bg-teal-500 selection:text-white">

    @auth
    <!-- Sidebar Khusus Desktop (Otomatis Sembunyi Penuh di Layar HP/Mobile) -->
    <aside class="hidden lg:flex lg:flex-col lg:static w-72 bg-white/95 backdrop-blur-xl h-full border-r border-slate-200/80 z-40 shadow-none">
        <div class="flex flex-col h-full overflow-hidden">
            <!-- Brand Logo -->
            <div class="h-20 flex-shrink-0 flex items-center justify-between px-6 border-b border-slate-100">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-12 h-12 rounded-xl bg-white p-1 border border-slate-200/80 flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform duration-200 flex-shrink-0">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Haimob Dinkes Jabar" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-teal-800 via-teal-700 to-emerald-600">Haimob</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded font-extrabold uppercase tracking-wider bg-teal-50 text-teal-700 border border-teal-200/60">Jabar</span>
                        </div>
                        <p class="text-[11px] font-medium text-slate-400 tracking-wide">Dinkes Prov. Jawa Barat</p>
                    </div>
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-6 flex-1 overflow-y-auto">
                <div>
                    <span class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">Menu Utama</span>
                    <div class="space-y-1">
                        <a href="{{ route('dashboard') }}" class="group flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:text-teal-700 hover:bg-teal-50/70' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                </svg>
                            </div>
                            <span>Dashboard</span>
                        </a>

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('pegawai.index') }}" class="group flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('pegawai.*') ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:text-teal-700 hover:bg-teal-50/70' }}">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ request()->routeIs('pegawai.*') ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                                <span>Data Pegawai</span>
                            </a>
                        @endif

                        @if(auth()->user()->isSuperAdmin())
                            <a href="{{ route('master-data.index') }}" class="group flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('master-data.*') ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:text-teal-700 hover:bg-teal-50/70' }}">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ request()->routeIs('master-data.*') ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
                                    </svg>
                                </div>
                                <span>Master Data</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div>
                    <span class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">Kehadiran & Kinerja</span>
                    <div class="space-y-1">
                        {{-- Absen Harian --}}
                        <a href="{{ route('absen.input') }}" class="group flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('absen.input') ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:text-teal-700 hover:bg-teal-50/70' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ request()->routeIs('absen.input') ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.869v6.262a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </div>
                            <span>Absen Harian</span>
                        </a>

                        {{-- Input Kegiatan --}}
                        <a href="{{ route('kegiatan.input') }}" class="group flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('kegiatan.input') ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:text-teal-700 hover:bg-teal-50/70' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ request()->routeIs('kegiatan.input') ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </div>
                            <span>Input Kegiatan</span>
                        </a>

                        {{-- Presensi Pegawai (Monitoring absensi pegawai) --}}
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('absensi.index') }}" class="group flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('absensi.*') ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:text-teal-700 hover:bg-teal-50/70' }}">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ request()->routeIs('absensi.*') ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span>Presensi Pegawai</span>
                            </a>
                        @endif

                        <a href="{{ route('laporan-absensi.index') }}" class="group flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('laporan-absensi.*') ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:text-teal-700 hover:bg-teal-50/70' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ request()->routeIs('laporan-absensi.*') ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <span>Laporan Presensi</span>
                        </a>

                        <a href="{{ route('kegiatan.index') }}" class="group flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('kegiatan.*') ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:text-teal-700 hover:bg-teal-50/70' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ request()->routeIs('kegiatan.*') ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                            </div>
                            <span>Laporan Kegiatan</span>
                        </a>

                        {{-- Izin & Cuti (semua pegawai) --}}
                        <a href="{{ route('izin.input') }}" class="group flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('izin.input') ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:text-teal-700 hover:bg-teal-50/70' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ request()->routeIs('izin.input') ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span>Izin & Cuti</span>
                        </a>

                        {{-- Kelola Izin & Cuti (hanya admin) --}}
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('izin.index') }}" class="group flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('izin.index') ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:text-teal-700 hover:bg-teal-50/70' }}">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ request()->routeIs('izin.index') ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <span>Kelola Izin & Cuti</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Akun & Profil --}}
                <div>
                    <span class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">Akun Saya</span>
                    <div class="space-y-1">
                        <a href="{{ route('profile.index') }}" class="group flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('profile.*') ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:text-teal-700 hover:bg-teal-50/70' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ request()->routeIs('profile.*') ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-teal-100 group-hover:text-teal-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <span>Profil Saya</span>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- User Profile Card in Sidebar Bottom -->
            <div class="p-4 border-t border-slate-100 bg-slate-50/60 flex-shrink-0">
            <a href="{{ route('profile.index') }}" class="flex items-center gap-3 p-2.5 rounded-xl bg-white hover:bg-teal-50/70 border border-slate-200/70 hover:border-teal-200 shadow-sm mb-3 transition group cursor-pointer" title="Kelola Profil & Kepegawaian Saya">
                <div class="w-10 h-10 rounded-full overflow-hidden bg-gradient-to-br from-teal-500 to-emerald-600 text-white font-bold flex items-center justify-center text-sm shadow-sm ring-2 ring-white flex-shrink-0">
                    @if(auth()->user()->foto)
                        <img src="{{ route('media.profil', auth()->user()->foto) }}" alt="Foto" class="w-full h-full object-cover" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='{{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->username ?? 'U', 0, 2)) }}';">
                    @else
                        {{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->username ?? 'U', 0, 2)) }}
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-slate-800 group-hover:text-teal-700 truncate">{{ auth()->user()->nama ?? auth()->user()->username }}</p>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="inline-block w-2 h-2 rounded-full {{ auth()->user()->isSuperAdmin() ? 'bg-amber-500' : (auth()->user()->isAdminUptd() ? 'bg-teal-500' : 'bg-emerald-500') }}"></span>
                        <p class="text-[11px] font-semibold text-slate-500 truncate">
                            {{ auth()->user()->role_title }}
                        </p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-teal-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            
            <a 
                href="{{ route('logout') }}" 
                class="flex items-center justify-center gap-2 w-full py-2 px-3 text-xs font-bold text-red-600 hover:text-white bg-red-50 hover:bg-red-600 border border-red-200/70 hover:border-red-600 rounded-lg transition-all duration-200 shadow-sm"
                onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?')"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar Aplikasi
            </a>
        </div>
    </aside>
    @endauth

    <!-- Main Content Area -->
    <main class="flex-1 overflow-y-auto bg-slate-50/70 flex flex-col">
        <!-- Subtle Ambient Background Glow -->
        <div class="absolute top-0 left-0 w-full h-80 bg-gradient-to-b from-teal-100/40 via-teal-50/20 to-transparent pointer-events-none z-0"></div>

        {{-- Floating PWA Install Banner untuk Tampilan Mobile Native (Layar Penuh Otomatis Permanen) --}}
        <div id="pwa-install-banner" class="hidden fixed top-2 left-3 right-3 sm:left-auto sm:right-4 sm:w-96 z-50 p-3 bg-gradient-to-r from-teal-800 to-teal-900 text-white rounded-2xl shadow-2xl border border-teal-500/40 flex items-center justify-between gap-3 transition-all duration-300">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-xl bg-white/20 p-1 flex items-center justify-center flex-shrink-0">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold truncate">Pasang Aplikasi Haimob</p>
                    <p class="text-[10px] text-teal-200 truncate">Mode Layar Penuh otomatis permanen</p>
                </div>
            </div>
            <div class="flex items-center gap-1.5 flex-shrink-0">
                <button type="button" id="btn-pwa-install" class="px-3 py-1.5 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-white font-extrabold text-[11px] shadow-sm transition active:scale-95 cursor-pointer">
                    Pasang
                </button>
                <button type="button" onclick="dismissPwaBanner()" class="p-1 rounded-lg hover:bg-white/10 text-teal-200 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <div class="relative z-10 flex-1 flex flex-col">
            @auth
            <!-- Top Navbar Header -->
            <header class="h-16 sm:h-20 glass flex items-center justify-between px-4 sm:px-6 lg:px-8 border-b border-slate-200/70 sticky top-0 z-20">
                <div class="flex items-center gap-2.5 sm:gap-3">
                    {{-- Logo Brand di Navbar Khusus Mobile (Sidebar Dinonaktifkan di HP) --}}
                    <div class="w-9 h-9 rounded-xl bg-white p-1 border border-slate-200/80 flex items-center justify-center shadow-xs flex-shrink-0 lg:hidden">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Haimob Dinkes Jabar" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg lg:text-xl font-extrabold text-slate-800 tracking-tight">{{ $title ?? 'Dashboard' }}</h2>
                        <p class="text-[11px] text-slate-400 font-medium hidden sm:block">Dinas Kesehatan Provinsi Jawa Barat</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Today Date Chip -->
                    <div class="hidden sm:flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 shadow-sm text-xs font-semibold text-slate-600">
                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                    </div>

                    <!-- Tombol Fullscreen / Layar Penuh (Mobile-First) -->
                    <button 
                        type="button" 
                        onclick="toggleAppFullscreen()" 
                        id="btn-app-fullscreen"
                        class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full bg-white hover:bg-teal-50 border border-slate-200 hover:border-teal-300 text-slate-700 hover:text-teal-700 text-[11px] sm:text-xs font-bold transition shadow-xs cursor-pointer active:scale-95"
                        title="Mode Layar Penuh"
                    >
                        <svg id="icon-fs-enter" class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 8V4m0 0h4M4 4l5 5m11-5h-4m4 0v4m0-4l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                        </svg>
                        <svg id="icon-fs-exit" class="w-3.5 h-3.5 text-teal-600 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 14h6m0 0v6m0-6l-7 7m17-7h-6m0 0v6m0-6l7 7M10 4v6m0 0H4m6 0L3 3m11 7h6m-6 0V4m0 6l7-7"/>
                        </svg>
                        <span id="label-fs" class="text-[10px] sm:text-xs font-extrabold">Layar Penuh</span>
                    </button>

                    <!-- Tombol Profil Pengguna -->
                    <a 
                        href="{{ route('profile.index') }}" 
                        class="inline-flex items-center gap-2 p-1 pl-1.5 sm:pr-3 rounded-full bg-white hover:bg-teal-50 border border-slate-200 hover:border-teal-300 text-slate-700 hover:text-teal-700 text-xs font-bold transition shadow-xs group"
                        title="Profil & Kepegawaian Saya"
                    >
                        <div class="w-6 h-6 sm:w-7 sm:h-7 rounded-full overflow-hidden bg-gradient-to-tr from-teal-600 to-emerald-500 text-white text-[10px] font-extrabold flex items-center justify-center flex-shrink-0">
                            @if(auth()->user()->foto)
                                <img src="{{ route('media.profil', auth()->user()->foto) }}" alt="Foto" class="w-full h-full object-cover" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='{{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->username ?? 'U', 0, 2)) }}';">
                            @else
                                {{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->username ?? 'U', 0, 2)) }}
                            @endif
                        </div>
                        <span class="hidden sm:inline truncate max-w-[120px]">{{ auth()->user()->nama ?? auth()->user()->username }}</span>
                    </a>

                    <!-- Online Status Badge -->
                    <div class="flex items-center gap-1.5 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-700 text-[11px] sm:text-xs font-bold shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Online</span>
                    </div>
                </div>
            </header>
            @endauth
        
            <!-- Page Slot Content -->
            <div class="{{ auth()->check() ? 'p-3.5 sm:p-6 lg:p-8 pb-28 lg:pb-8 flex-1 max-w-full w-full mx-auto' : 'w-full h-full' }}">
                {{ $slot }}
            </div>

            @auth
            <!-- Minimal Footer -->
            <footer class="py-4 px-4 sm:px-8 text-center text-xs text-slate-400 border-t border-slate-200/50 mt-auto hidden lg:block">
                &copy; {{ date('Y') }} Haimob &bull; Dinas Kesehatan Provinsi Jawa Barat &bull; Sistem Presensi &amp; Kinerja Pegawai.
            </footer>
            @endauth
        </div>
    </main>

    @auth
    <!-- Mobile Bottom Navigation Bar (5 Icon: Beranda, Kegiatan, Absen, Laporan, Keluar) -->
    <div x-data="{ showLaporan: false }" class="lg:hidden">
        {{-- Backdrop untuk Menu Laporan --}}
        <div 
            x-show="showLaporan" 
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="showLaporan = false"
            class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-30"
            style="display: none;"
        ></div>

        {{-- Popover Sheet Menu Laporan --}}
        <div 
            x-show="showLaporan" 
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 scale-95"
            @click.away="showLaporan = false"
            class="fixed bottom-16 right-3 left-3 sm:left-auto sm:right-16 sm:w-80 bg-white rounded-2xl shadow-2xl border border-slate-200/90 p-3.5 z-40"
            style="display: none;"
        >
            <div class="flex items-center justify-between pb-2 mb-2 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center text-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </span>
                    <span class="text-xs font-extrabold text-slate-800">Pilih Jenis Laporan</span>
                </div>
                <button @click="showLaporan = false" type="button" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="space-y-1.5">
                {{-- Opsi 1: Laporan Presensi --}}
                <a 
                    href="{{ route('laporan-absensi.index') }}" 
                    class="flex items-center gap-3 p-2.5 rounded-xl transition-all {{ request()->routeIs('laporan-absensi.*') ? 'bg-teal-50 text-teal-800 font-bold border border-teal-200' : 'hover:bg-slate-50 text-slate-700 font-medium' }}"
                >
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 {{ request()->routeIs('laporan-absensi.*') ? 'bg-teal-600 text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold truncate">Laporan Presensi</p>
                        <p class="text-[10px] text-slate-400 truncate">Rekap kehadiran & jam kerja</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                {{-- Opsi 2: Laporan Kegiatan --}}
                <a 
                    href="{{ route('kegiatan.index') }}" 
                    class="flex items-center gap-3 p-2.5 rounded-xl transition-all {{ request()->routeIs('kegiatan.index') ? 'bg-teal-50 text-teal-800 font-bold border border-teal-200' : 'hover:bg-slate-50 text-slate-700 font-medium' }}"
                >
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 {{ request()->routeIs('kegiatan.index') ? 'bg-teal-600 text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold truncate">Laporan Kegiatan</p>
                        <p class="text-[10px] text-slate-400 truncate">Rekap aktivitas harian kinerja</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                {{-- Opsi 3: Izin & Cuti --}}
                <a 
                    href="{{ route('izin.input') }}" 
                    class="flex items-center gap-3 p-2.5 rounded-xl transition-all {{ request()->routeIs('izin.input') ? 'bg-teal-50 text-teal-800 font-bold border border-teal-200' : 'hover:bg-slate-50 text-slate-700 font-medium' }}"
                >
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 {{ request()->routeIs('izin.input') ? 'bg-teal-600 text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold truncate">Izin & Cuti</p>
                        <p class="text-[10px] text-slate-400 truncate">Ajukan & pantau izin / cuti</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                {{-- Opsi 4: Profil Saya --}}
                <a 
                    href="{{ route('profile.index') }}" 
                    class="flex items-center gap-3 p-2.5 rounded-xl transition-all {{ request()->routeIs('profile.*') ? 'bg-teal-50 text-teal-800 font-bold border border-teal-200' : 'hover:bg-slate-50 text-slate-700 font-medium' }}"
                >
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 {{ request()->routeIs('profile.*') ? 'bg-teal-600 text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold truncate">Profil Saya</p>
                        <p class="text-[10px] text-slate-400 truncate">Biodata, password &amp; foto profil</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        {{-- Navigasi 5 Icon: Beranda, Kegiatan, Absen, Laporan, Keluar --}}
        <nav class="fixed bottom-0 left-0 right-0 z-30 bg-white/95 backdrop-blur-xl border-t border-slate-200/80 shadow-2xl py-1.5 px-1 grid grid-cols-5 items-center">
            {{-- 1. Beranda --}}
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center py-1 px-1 rounded-xl transition-all duration-150 {{ request()->routeIs('dashboard') ? 'text-teal-700 font-black' : 'text-slate-400 hover:text-slate-600 font-semibold' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-teal-600 scale-110' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="text-[9px] tracking-tight mt-0.5">Beranda</span>
            </a>

            {{-- 2. Kegiatan --}}
            <a href="{{ route('kegiatan.input') }}" class="flex flex-col items-center py-1 px-1 rounded-xl transition-all duration-150 {{ request()->routeIs('kegiatan.input') ? 'text-teal-700 font-black' : 'text-slate-400 hover:text-slate-600 font-semibold' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('kegiatan.input') ? 'text-teal-600 scale-110' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="text-[9px] tracking-tight mt-0.5">Kegiatan</span>
            </a>

            {{-- 3. Absen (Floating Highlighted Center Button) --}}
            <a href="{{ route('absen.input') }}" class="flex flex-col items-center -mt-5 group transition-transform active:scale-95">
                <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-teal-600 via-teal-500 to-emerald-500 text-white flex items-center justify-center shadow-lg shadow-teal-500/35 ring-4 ring-white group-hover:shadow-teal-500/50 transition-all duration-200 {{ request()->routeIs('absen.input') ? 'ring-teal-200 scale-105 shadow-xl' : '' }}">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <span class="text-[9px] tracking-tight mt-1 {{ request()->routeIs('absen.input') ? 'text-teal-700 font-black' : 'text-slate-600 font-bold' }}">Absen</span>
            </a>

            {{-- 4. Laporan (Dropdown Pilihan: Laporan Presensi & Laporan Kegiatan) --}}
            <button 
                type="button" 
                @click="showLaporan = !showLaporan" 
                class="flex flex-col items-center py-1 px-1 rounded-xl transition-all duration-150 {{ (request()->routeIs('laporan-absensi.*') || request()->routeIs('kegiatan.index')) ? 'text-teal-700 font-black' : 'text-slate-400 hover:text-slate-600 font-semibold' }} cursor-pointer"
            >
                <div class="relative">
                    <svg class="w-5 h-5 {{ (request()->routeIs('laporan-absensi.*') || request()->routeIs('kegiatan.index')) ? 'text-teal-600 scale-110' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    @if(request()->routeIs('laporan-absensi.*') || request()->routeIs('kegiatan.index'))
                        <span class="absolute -top-0.5 -right-0.5 w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                    @endif
                </div>
                <span class="text-[9px] tracking-tight mt-0.5 flex items-center gap-0.5">
                    Laporan
                    <svg class="w-2.5 h-2.5 transition-transform duration-200" :class="showLaporan ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                </span>
            </button>

            {{-- 5. Keluar --}}
            <a href="{{ route('logout') }}" onclick="return confirm('Apakah Anda yakin ingin keluar dari aplikasi?')" class="flex flex-col items-center py-1 px-1 rounded-xl transition-all duration-150 text-rose-500 hover:text-rose-700 font-semibold cursor-pointer">
                <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span class="text-[9px] tracking-tight mt-0.5">Keluar</span>
            </a>
        </nav>
    </div>
    @endauth

    <!-- Script Dukungan PWA & Layar Penuh Otomatis untuk Ponsel/Mobile -->
    <script>
        // 1. Register Service Worker untuk PWA
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('{{ asset("sw.js") }}').catch(function(err){});
            });
        }

        // 2. Fullscreen Core API
        function toggleAppFullscreen() {
            var doc = document.documentElement;
            var isFs = document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement;

            if (!isFs) {
                if (doc.requestFullscreen) {
                    doc.requestFullscreen().catch(function(err){});
                } else if (doc.webkitRequestFullscreen) {
                    doc.webkitRequestFullscreen();
                } else if (doc.mozRequestFullScreen) {
                    doc.mozRequestFullScreen();
                } else if (doc.msRequestFullscreen) {
                    doc.msRequestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen().catch(function(err){});
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                } else if (document.mozCancelFullScreen) {
                    document.mozCancelFullScreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }
            }
        }

        function updateFullscreenUI() {
            var isFs = !!(document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement);
            var enterIcon = document.getElementById('icon-fs-enter');
            var exitIcon = document.getElementById('icon-fs-exit');
            var label = document.getElementById('label-fs');

            if (enterIcon && exitIcon) {
                if (isFs) {
                    enterIcon.classList.add('hidden');
                    exitIcon.classList.remove('hidden');
                    if (label) label.textContent = 'Normal';
                } else {
                    enterIcon.classList.remove('hidden');
                    exitIcon.classList.add('hidden');
                    if (label) label.textContent = 'Layar Penuh';
                }
            }
        }

        document.addEventListener('fullscreenchange', function() {
            var isFs = !!(document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement);
            if (!isFs) {
                // Jika user keluar fullscreen secara manual, jangan paksa auto-fullscreen lagi di sesi ini
                sessionStorage.setItem('haimob_fs_dismissed', '1');
            }
            updateFullscreenUI();
        });
        document.addEventListener('webkitfullscreenchange', updateFullscreenUI);
        document.addEventListener('mozfullscreenchange', updateFullscreenUI);
        document.addEventListener('MSFullscreenChange', updateFullscreenUI);

        // 3. Otomatisasi Layar Penuh pada Ponsel (Mobile First Interaction)
        // Browser mobile melarang fullscreen tanpa user-gesture, jadi kita trigger otomatis pada sentuhan/tap pertama
        (function() {
            var isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || window.innerWidth < 1024;
            var isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

            if (isMobile && !isStandalone) {
                var autoFsTriggered = false;
                function triggerAutoFullscreen() {
                    if (autoFsTriggered) return;
                    autoFsTriggered = true;

                    if (!sessionStorage.getItem('haimob_fs_dismissed')) {
                        var doc = document.documentElement;
                        var isFs = document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement;
                        if (!isFs) {
                            if (doc.requestFullscreen) {
                                doc.requestFullscreen().catch(function(err){});
                            } else if (doc.webkitRequestFullscreen) {
                                doc.webkitRequestFullscreen();
                            }
                        }
                    }

                    document.removeEventListener('click', triggerAutoFullscreen, true);
                    document.removeEventListener('touchstart', triggerAutoFullscreen, true);
                }

                document.addEventListener('click', triggerAutoFullscreen, { once: true, capture: true, passive: true });
                document.addEventListener('touchstart', triggerAutoFullscreen, { once: true, capture: true, passive: true });
            }
        })();

        // 4. PWA Installation Handler (Tombol Pasang Aplikasi Layar Penuh Permanen)
        var deferredPrompt;
        window.addEventListener('beforeinstallprompt', function(e) {
            e.preventDefault();
            deferredPrompt = e;
            var isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            var banner = document.getElementById('pwa-install-banner');
            if (banner && !isStandalone && !localStorage.getItem('haimob_pwa_dismissed')) {
                banner.classList.remove('hidden');
            }
        });

        var btnInstall = document.getElementById('btn-pwa-install');
        if (btnInstall) {
            btnInstall.addEventListener('click', function() {
                if (deferredPrompt) {
                    deferredPrompt.prompt();
                    deferredPrompt.userChoice.then(function(choiceResult) {
                        if (choiceResult.outcome === 'accepted') {
                            dismissPwaBanner();
                        }
                        deferredPrompt = null;
                    });
                }
            });
        }

        function dismissPwaBanner() {
            var banner = document.getElementById('pwa-install-banner');
            if (banner) banner.classList.add('hidden');
            localStorage.setItem('haimob_pwa_dismissed', '1');
        }
    </script>

    @livewireScripts
</body>
</html>
