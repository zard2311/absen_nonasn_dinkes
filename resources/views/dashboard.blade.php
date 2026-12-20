<x-layouts.app>
    <x-slot:title>Dashboard</x-slot:title>

    <div class="space-y-4 sm:space-y-6 lg:space-y-8">
        {{-- Flash Notification --}}
        @if(session()->has('error'))
            <div class="p-3.5 sm:p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-bold flex items-center gap-2.5 shadow-sm">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Mobile-First Notice: Belum Absen Masuk Hari Ini (Khusus Pegawai) --}}
        @if(!$isAdmin && !$absenMasukHariIni)
            <div class="p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-amber-500 via-amber-600 to-orange-500 text-white shadow-lg shadow-amber-500/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
                <div class="flex items-start sm:items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center flex-shrink-0 mt-0.5 sm:mt-0">
                        <svg class="w-5 h-5 text-white animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-extrabold tracking-tight">Anda Belum Absen Masuk Hari Ini!</p>
                        <p class="text-xs text-amber-100 leading-snug mt-0.5">Sesuai ketentuan, wajib melakukan presensi swafoto & GPS terlebih dahulu sebelum mengisi kegiatan harian.</p>
                    </div>
                </div>
                <a href="{{ route('absen.input') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white text-amber-900 text-xs sm:text-sm font-black shadow-md hover:bg-amber-50 active:scale-95 transition flex-shrink-0">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Absen Masuk Sekarang
                </a>
            </div>
        @endif

        {{-- Welcome Hero Banner --}}
        <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-r from-teal-700 via-teal-600 to-emerald-600 p-4 sm:p-7 lg:p-9 text-white shadow-card">
            <!-- Decorative circle overlays -->
            <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
            <div class="absolute -left-16 -bottom-16 w-64 h-64 rounded-full bg-emerald-400/20 blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4 sm:gap-6">
                <div class="space-y-1.5 sm:space-y-2">
                    <div class="inline-flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-[11px] sm:text-xs font-semibold text-teal-100 border border-white/20">
                        <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-300 animate-ping"></span>
                        <span>{{ ($isAdminUptd ?? false) ? 'Haimob • Admin ' . ($lokasiLabel ?? 'UPTD / RS') : 'Haimob • Dinkes Prov. Jabar' }}</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold tracking-tight">
                        Selamat Datang, {{ auth()->user()->nama ?? auth()->user()->username }} 👋
                    </h1>
                    <p class="text-xs sm:text-sm lg:text-base text-teal-100/90 max-w-2xl leading-relaxed">
                        @if($isAdmin)
                            @if($isAdminUptd ?? false)
                                Kelola data pegawai, pantau kedisiplinan presensi, serta verifikasi laporan kinerja kegiatan staf khusus di lingkungan {{ $lokasiLabel ?? 'UPTD / RS' }}.
                            @else
                                Kelola data pegawai, pantau kedisiplinan presensi, serta verifikasi laporan kinerja kegiatan seluruh staf secara terpusat se-Jawa Barat.
                            @endif
                        @else
                            Portal layanan mandiri pencatatan kehadiran (swafoto & GPS), pengisian kegiatan harian, dan pencetakan rekapitulasi kinerja Anda.
                        @endif
                    </p>
                </div>

                {{-- Quick Action Buttons --}}
                <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 sm:gap-3 w-full md:w-auto">
                    <a href="{{ route('absen.input') }}" class="flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2.5 rounded-xl bg-white text-teal-800 hover:bg-teal-50 text-xs sm:text-sm font-extrabold shadow-md transition-all active:scale-95 text-center">
                        <svg class="w-4 h-4 text-teal-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Absen Sekarang</span>
                    </a>
                    <a href="{{ route('kegiatan.input') }}" class="flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-white text-xs sm:text-sm font-extrabold shadow-md transition-all active:scale-95 text-center">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Input Kegiatan</span>
                    </a>
                    <a href="{{ route('laporan-absensi.index') }}" class="flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2.5 rounded-xl bg-teal-800/40 hover:bg-teal-800/60 backdrop-blur-md text-white text-xs sm:text-sm font-semibold border border-white/20 transition-all active:scale-95 text-center">
                        <svg class="w-4 h-4 text-teal-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Rekap Absen</span>
                    </a>
                    <a href="{{ route('kegiatan.index') }}" class="flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2.5 rounded-xl bg-teal-800/40 hover:bg-teal-800/60 backdrop-blur-md text-white text-xs sm:text-sm font-semibold border border-white/20 transition-all active:scale-95 text-center">
                        <svg class="w-4 h-4 text-teal-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span>Rekap Kegiatan</span>
                    </a>
                </div>
            </div>
        </div>

        @if($isAdmin)
            {{-- ==================== DASHBOARD KHUSUS ADMINISTRATOR ==================== --}}
            <!-- 4 Metric Stat Cards Admin -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <!-- Card 1: Total Pegawai -->
                <div class="glass p-5 sm:p-6 rounded-2xl shadow-soft hover:shadow-card transition-all duration-300 border border-slate-200/80 group">
                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pegawai</span>
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-600 group-hover:scale-110 group-hover:bg-teal-600 group-hover:text-white transition-all duration-300 shadow-sm">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <p class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">{{ number_format($totalPegawai) }}</p>
                        <span class="text-xs font-semibold text-slate-400">Pegawai</span>
                    </div>
                    <div class="mt-2.5 sm:mt-3 flex items-center gap-1.5 text-xs font-medium text-emerald-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Terdaftar di sistem</span>
                    </div>
                </div>

                <!-- Card 2: Presensi Hari Ini -->
                <div class="glass p-5 sm:p-6 rounded-2xl shadow-soft hover:shadow-card transition-all duration-300 border border-slate-200/80 group">
                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Presensi Hari Ini</span>
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300 shadow-sm">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <p class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">{{ number_format($presensiHariIni) }}</p>
                        <span class="text-xs font-semibold text-slate-400">Kehadiran</span>
                    </div>
                    <div class="mt-2.5 sm:mt-3 flex items-center gap-1.5 text-xs font-medium text-teal-600">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Tanggal: {{ date('d M Y') }}</span>
                    </div>
                </div>

                <!-- Card 3: Total Kegiatan -->
                <div class="glass p-5 sm:p-6 rounded-2xl shadow-soft hover:shadow-card transition-all duration-300 border border-slate-200/80 group">
                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Kegiatan</span>
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 shadow-sm">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <p class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">{{ number_format($totalKegiatan) }}</p>
                        <span class="text-xs font-semibold text-slate-400">Laporan</span>
                    </div>
                    <div class="mt-2.5 sm:mt-3 flex items-center gap-1.5 text-xs font-medium text-blue-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        <span>Seluruh dinas</span>
                    </div>
                </div>

                <!-- Card 4: Kegiatan Pending -->
                <div class="glass p-5 sm:p-6 rounded-2xl shadow-soft hover:shadow-card transition-all duration-300 border border-slate-200/80 group">
                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pending Verifikasi</span>
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-white transition-all duration-300 shadow-sm">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <p class="text-2xl sm:text-3xl font-extrabold {{ $kegiatanPending > 0 ? 'text-amber-600' : 'text-slate-800' }} tracking-tight">
                            {{ number_format($kegiatanPending) }}
                        </p>
                        <span class="text-xs font-semibold text-slate-400">Menunggu</span>
                    </div>
                    <div class="mt-2.5 sm:mt-3 flex items-center gap-1.5 text-xs font-medium {{ $kegiatanPending > 0 ? 'text-amber-600' : 'text-emerald-600' }}">
                        @if($kegiatanPending > 0)
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                            <span>Perlu diverifikasi</span>
                        @else
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Semua terverifikasi</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 2 Column Section Admin: Monitoring Presensi & Kegiatan Seluruh Dinas -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-8">
                <!-- Left: Presensi Terbaru Seluruh Dinas -->
                <div class="glass rounded-2xl sm:rounded-3xl p-4 sm:p-6 shadow-soft border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3 sm:pb-4 mb-3 sm:mb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-lg bg-teal-100/70 text-teal-700 flex items-center justify-center font-bold">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-bold text-slate-800">Presensi Terbaru Seluruh Dinas</h3>
                                    <p class="text-[11px] sm:text-xs text-slate-400">Monitoring kehadiran terkini pegawai</p>
                                </div>
                            </div>
                            <a href="{{ route('absensi.index') }}" class="text-xs font-bold text-teal-600 hover:text-teal-700 hover:underline flex items-center gap-1">
                                Lihat Semua
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse($recentAbsensi as $item)
                                <div class="py-2.5 sm:py-3 flex items-center justify-between gap-3 hover:bg-slate-50/60 px-2 rounded-xl transition-colors">
                                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-slate-200 to-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center flex-shrink-0 border border-slate-200">
                                            {{ strtoupper(substr($item->pegawai->nama ?? $item->nama ?? 'P', 0, 2)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-800 truncate">
                                                {{ $item->pegawai->nama ?? $item->nama }}
                                            </p>
                                            <p class="text-[11px] text-teal-600 font-medium font-mono">
                                                {{ $item->pegawai->nip ?? 'NIP: -' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right flex-shrink-0 space-y-0.5 sm:space-y-1">
                                        @if($item->jenis == 'masuk')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Masuk
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-teal-50 text-teal-700 border border-teal-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span> Pulang
                                            </span>
                                        @endif
                                        <p class="text-[10px] sm:text-[11px] font-medium text-slate-400">
                                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d M') }} &bull; {{ substr($item->jam, 0, 5) }}
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <div class="py-8 text-center text-slate-400 text-xs">Belum ada data presensi</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right: Kegiatan Pegawai Terbaru Seluruh Dinas -->
                <div class="glass rounded-2xl sm:rounded-3xl p-4 sm:p-6 shadow-soft border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3 sm:pb-4 mb-3 sm:mb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-lg bg-emerald-100/70 text-emerald-700 flex items-center justify-center font-bold">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-bold text-slate-800">Kegiatan Pegawai Terkini</h3>
                                    <p class="text-[11px] sm:text-xs text-slate-400">Laporan kinerja yang baru diinput</p>
                                </div>
                            </div>
                            <a href="{{ route('kegiatan.index') }}" class="text-xs font-bold text-teal-600 hover:text-teal-700 hover:underline flex items-center gap-1">
                                Lihat Semua
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse($recentKegiatan as $kg)
                                <div class="py-2.5 sm:py-3 flex items-start justify-between gap-3 hover:bg-slate-50/60 px-2 rounded-xl transition-colors">
                                    <div class="min-w-0 space-y-1">
                                        <div class="flex items-center gap-2">
                                            <p class="text-xs font-bold text-slate-800 truncate">{{ $kg->pegawai->nama ?? 'Pegawai' }}</p>
                                            <span class="text-[10px] text-slate-400">&bull; {{ \Carbon\Carbon::parse($kg->tanggal)->format('d M Y') }}</span>
                                        </div>
                                        <p class="text-xs text-slate-600 line-clamp-1 leading-snug">
                                            {{ $kg->kegiatan }}
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0 pt-0.5">
                                        @if($kg->verif == 1)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                ✓ Terverifikasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                ⏳ Menunggu
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="py-8 text-center text-slate-400 text-xs">Belum ada laporan kegiatan</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- ==================== DASHBOARD KHUSUS PEGAWAI (MOBILE COMPATIBLE) ==================== --}}
            <!-- Responsive Grid: Presensi Masuk, Presensi Pulang, Kegiatan Hari Ini, Kinerja Bulan Ini -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                <!-- Card 1: Presensi Masuk (Full width on mobile, 1 col on sm+) -->
                @php
                    $isMasukTerlambat = $absenMasukHariIni && !empty($punctuality['is_terlambat']);
                @endphp
                <div class="col-span-2 sm:col-span-1 glass p-4 sm:p-6 rounded-2xl shadow-soft border {{ $isMasukTerlambat ? 'border-rose-300 bg-rose-50/50' : ($absenMasukHariIni ? 'border-emerald-200/80 bg-emerald-50/30' : 'border-amber-200/80 bg-amber-50/30') }} flex flex-col justify-between transition-all">
                    <div>
                        <div class="flex items-center justify-between mb-2.5 sm:mb-3">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="text-[11px] font-extrabold uppercase tracking-wider {{ $isMasukTerlambat ? 'text-rose-700' : ($absenMasukHariIni ? 'text-emerald-700' : 'text-amber-800') }}">Presensi Masuk</span>
                                @if($isMasukTerlambat)
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-black bg-rose-100 text-rose-700 border border-rose-300">
                                        ⚠️ {{ $punctuality['terlambat_label'] ?? 'Terlambat' }}
                                    </span>
                                @endif
                            </div>
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center {{ $isMasukTerlambat ? 'bg-rose-100 text-rose-700' : ($absenMasukHariIni ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xl sm:text-2xl font-black font-mono {{ $isMasukTerlambat ? 'text-rose-600' : ($absenMasukHariIni ? 'text-emerald-700' : 'text-amber-700') }}">
                                    {{ $absenMasukHariIni ? substr($absenMasukHariIni->jam, 0, 5) . ' WIB' : 'Belum Absen' }}
                                </p>
                                <p class="text-xs {{ $isMasukTerlambat ? 'text-rose-600 font-semibold' : 'text-slate-500' }} mt-1 truncate">
                                    @if($isMasukTerlambat)
                                        Terlambat (Shift: {{ $activeShift?->jam_kerja ?? 'Normal' }})
                                    @elseif($absenMasukHariIni && isset($activeShift))
                                        {{ $activeShift->jam_kerja }} ({{ substr($activeShift->masuk, 0, 5) }} - {{ substr($activeShift->keluar, 0, 5) }} WIB)
                                    @elseif($absenMasukHariIni)
                                        Tercatat hadir tepat waktu
                                    @else
                                        Wajib absen masuk sebelum input kegiatan
                                    @endif
                                </p>
                            </div>
                            @if($absenMasukHariIni && !empty($absenMasukHariIni->nama_disimpan))
                                <a href="{{ asset('storage/absensi/' . $absenMasukHariIni->nama_disimpan) }}" target="_blank" class="block flex-shrink-0 group" title="Lihat Foto Selfie Masuk">
                                    <img 
                                        src="{{ asset('storage/absensi/' . $absenMasukHariIni->nama_disimpan) }}" 
                                        class="w-12 h-12 rounded-xl object-cover border-2 {{ $isMasukTerlambat ? 'border-rose-400' : 'border-emerald-400' }} shadow-xs group-hover:scale-110 transition" 
                                        alt="Selfie Masuk"
                                        onerror="this.style.display='none';"
                                    >
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="pt-3.5 sm:pt-4 mt-2 border-t border-slate-200/60">
                        @if(!$absenMasukHariIni)
                            <a href="{{ route('absen.input') }}" class="inline-flex items-center justify-center gap-1.5 w-full py-2.5 bg-amber-600 hover:bg-amber-700 active:scale-95 text-white rounded-xl text-xs sm:text-sm font-bold shadow transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Absen Masuk Sekarang
                            </a>
                        @else
                            <div class="flex items-center justify-between text-xs font-bold {{ $isMasukTerlambat ? 'text-rose-700' : 'text-emerald-700' }}">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-4 h-4 {{ $isMasukTerlambat ? 'text-rose-500' : 'text-emerald-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    {{ $isMasukTerlambat ? 'Masuk (Terlambat)' : 'Sudah Masuk Hari Ini' }}
                                </span>
                                <span class="text-[10px] {{ $isMasukTerlambat ? 'text-rose-700 bg-rose-100' : 'text-emerald-600 bg-emerald-100/70' }} px-2 py-0.5 rounded-full font-mono">Tercatat</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card 2: Presensi Pulang (Full width on mobile, 1 col on sm+) -->
                @php
                    $isKeluarCepat = $absenKeluarHariIni && !empty($punctuality['is_pulang_cepat']);
                @endphp
                <div class="col-span-2 sm:col-span-1 glass p-4 sm:p-6 rounded-2xl shadow-soft border {{ $isKeluarCepat ? 'border-rose-300 bg-rose-50/50' : ($absenKeluarHariIni ? 'border-teal-200/80 bg-teal-50/30' : 'border-slate-200/80') }} flex flex-col justify-between transition-all">
                    <div>
                        <div class="flex items-center justify-between mb-2.5 sm:mb-3">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="text-[11px] font-extrabold uppercase tracking-wider {{ $isKeluarCepat ? 'text-rose-700' : ($absenKeluarHariIni ? 'text-teal-700' : 'text-slate-500') }}">Presensi Pulang</span>
                                @if($isKeluarCepat)
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-black bg-rose-100 text-rose-700 border border-rose-300">
                                        ⚠️ {{ $punctuality['pulang_cepat_label'] ?? 'Pulang Cepat' }}
                                    </span>
                                @endif
                            </div>
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center {{ $isKeluarCepat ? 'bg-rose-100 text-rose-700' : ($absenKeluarHariIni ? 'bg-teal-100 text-teal-700' : 'bg-slate-100 text-slate-500') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xl sm:text-2xl font-black font-mono {{ $isKeluarCepat ? 'text-rose-600' : ($absenKeluarHariIni ? 'text-teal-700' : 'text-slate-400') }}">
                                    {{ $absenKeluarHariIni ? substr($absenKeluarHariIni->jam, 0, 5) . ' WIB' : 'Belum Pulang' }}
                                </p>
                                <p class="text-xs {{ $isKeluarCepat ? 'text-rose-600 font-semibold' : 'text-slate-500' }} mt-1">
                                    @if($isKeluarCepat)
                                        {{ $punctuality['pulang_cepat_label'] ?? 'Pulang lebih awal dari shift' }}
                                    @elseif($absenKeluarHariIni)
                                        Presensi harian Anda telah lengkap
                                    @else
                                        Lakukan saat jam pulang kantor
                                    @endif
                                </p>
                            </div>
                            @if($absenKeluarHariIni && !empty($absenKeluarHariIni->nama_disimpan))
                                <a href="{{ asset('storage/absensi/' . $absenKeluarHariIni->nama_disimpan) }}" target="_blank" class="block flex-shrink-0 group" title="Lihat Foto Selfie Pulang">
                                    <img 
                                        src="{{ asset('storage/absensi/' . $absenKeluarHariIni->nama_disimpan) }}" 
                                        class="w-12 h-12 rounded-xl object-cover border-2 {{ $isKeluarCepat ? 'border-rose-400' : 'border-teal-400' }} shadow-xs group-hover:scale-110 transition" 
                                        alt="Selfie Pulang"
                                        onerror="this.style.display='none';"
                                    >
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="pt-3.5 sm:pt-4 mt-2 border-t border-slate-200/60">
                        @if($absenMasukHariIni && !$absenKeluarHariIni)
                            <a href="{{ route('absen.input') }}" class="inline-flex items-center justify-center gap-1.5 w-full py-2.5 bg-teal-600 hover:bg-teal-700 active:scale-95 text-white rounded-xl text-xs sm:text-sm font-bold shadow transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Absen Pulang Sekarang
                            </a>
                        @elseif($absenKeluarHariIni)
                            <div class="flex items-center justify-between text-xs font-bold {{ $isKeluarCepat ? 'text-rose-700' : 'text-teal-700' }}">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-4 h-4 {{ $isKeluarCepat ? 'text-rose-500' : 'text-teal-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    {{ $isKeluarCepat ? 'Pulang Lebih Awal' : 'Kehadiran Lengkap' }}
                                </span>
                                <span class="text-[10px] {{ $isKeluarCepat ? 'text-rose-700 bg-rose-100' : 'text-teal-600 bg-teal-100/70' }} px-2 py-0.5 rounded-full font-mono">Selesai</span>
                            </div>
                        @else
                            <span class="text-xs font-semibold text-slate-400 flex items-center gap-1 py-1">
                                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Menunggu absen masuk
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Card 3: Kegiatan Saya Hari Ini (Half-width on mobile, 1 col on lg+) -->
                <div class="col-span-1 glass p-3.5 sm:p-6 rounded-2xl shadow-soft border border-slate-200/80 flex flex-col justify-between transition-all">
                    <div>
                        <div class="flex items-center justify-between mb-2 sm:mb-3">
                            <span class="text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider text-slate-600 truncate">Kegiatan Hari Ini</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center font-bold flex-shrink-0">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </span>
                        </div>
                        <div class="flex items-baseline gap-1.5 sm:gap-2">
                            <p class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">{{ $kegiatanHariIniCount }}</p>
                            <span class="text-[10px] sm:text-xs font-semibold text-slate-400">Aktivitas</span>
                        </div>
                        <p class="text-[10px] sm:text-xs text-slate-500 mt-0.5 sm:mt-1 truncate">Hari ini</p>
                    </div>
                    <div class="pt-3 sm:pt-4 mt-2 border-t border-slate-200/60">
                        <a href="{{ route('kegiatan.input') }}" class="inline-flex items-center justify-center gap-1 w-full py-2 bg-teal-600 hover:bg-teal-700 active:scale-95 text-white rounded-xl text-[11px] sm:text-xs font-bold shadow transition text-center">
                            <svg class="w-3 h-3 flex-shrink-0 hidden sm:inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>+ Input</span>
                        </a>
                    </div>
                </div>

                <!-- Card 4: Kinerja Kegiatan Bulan Ini (Half-width on mobile, 1 col on lg+) -->
                <div class="col-span-1 glass p-3.5 sm:p-6 rounded-2xl shadow-soft border border-slate-200/80 flex flex-col justify-between transition-all">
                    <div>
                        <div class="flex items-center justify-between mb-2 sm:mb-3">
                            <span class="text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider text-slate-600 truncate">Kinerja Bulan Ini</span>
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold flex-shrink-0">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            </span>
                        </div>
                        <div class="flex items-baseline gap-1.5 sm:gap-2">
                            <p class="text-2xl sm:text-3xl font-extrabold text-teal-800 tracking-tight">{{ $kegiatanBulanIni }}</p>
                            <span class="text-[10px] sm:text-xs font-semibold text-slate-400">Total</span>
                        </div>
                        <p class="text-[10px] sm:text-xs text-emerald-600 font-semibold mt-0.5 sm:mt-1 truncate">
                            ✓ {{ $kegiatanVerifBulanIni }} verif
                        </p>
                    </div>
                    <div class="pt-3 sm:pt-4 mt-2 border-t border-slate-200/60">
                        <a href="{{ route('kegiatan.index') }}" class="inline-flex items-center justify-center gap-1 w-full py-2 bg-slate-100 hover:bg-slate-200 active:scale-95 text-slate-700 rounded-xl text-[11px] sm:text-xs font-bold transition text-center">
                            <span>Rekap</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2 Column Section Pegawai: Riwayat Presensi Pribadi & Riwayat Kegiatan Pribadi -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
                <!-- Left: Riwayat Presensi Saya -->
                <div class="glass rounded-2xl sm:rounded-3xl p-4 sm:p-6 shadow-soft border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3 sm:pb-4 mb-3 sm:mb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-teal-100/70 text-teal-700 flex items-center justify-center font-bold flex-shrink-0">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-bold text-slate-800">Riwayat Presensi Saya</h3>
                                    <p class="text-[10px] sm:text-xs text-slate-400">5 rekaman kehadiran terkini Anda</p>
                                </div>
                            </div>
                            <a href="{{ route('laporan-absensi.index') }}" class="text-xs font-bold text-teal-600 hover:text-teal-700 hover:underline flex items-center gap-1 px-2 py-1 rounded-lg hover:bg-teal-50 transition">
                                Cetak PDF
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse($myRecentAbsensi as $item)
                                <div class="py-2.5 sm:py-3 flex items-center justify-between gap-2.5 sm:gap-3 hover:bg-slate-50/60 px-1 sm:px-2 rounded-xl transition-colors">
                                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                                        @if($item->nama_disimpan)
                                            <a href="{{ asset('storage/absensi/' . $item->nama_disimpan) }}" target="_blank" class="block flex-shrink-0 group" title="Lihat Foto Selfie">
                                                <img 
                                                    src="{{ asset('storage/absensi/' . $item->nama_disimpan) }}" 
                                                    class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl object-cover border border-slate-200 shadow-2xs group-hover:scale-110 transition" 
                                                    alt="Selfie"
                                                    onerror="this.onerror=null; this.parentElement.style.display='none'; this.parentElement.nextElementSibling.style.display='flex';"
                                                >
                                            </a>
                                            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-teal-50 text-teal-700 font-bold text-xs items-center justify-center border border-teal-200 flex-shrink-0" style="display: none;">
                                                {{ strtoupper(substr($item->jenis, 0, 1)) }}
                                            </div>
                                        @else
                                            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-teal-50 text-teal-700 font-bold text-xs flex items-center justify-center border border-teal-200 flex-shrink-0">
                                                {{ strtoupper(substr($item->jenis, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="text-xs sm:text-sm font-bold text-slate-800 truncate">
                                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d F Y') }}
                                            </p>
                                            <p class="text-[11px] text-slate-500 font-mono flex items-center gap-1 mt-0.5">
                                                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                Pukul: {{ substr($item->jam, 0, 5) }} WIB
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        @if($item->jenis == 'masuk')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] sm:text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Masuk
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] sm:text-[11px] font-bold bg-teal-50 text-teal-700 border border-teal-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span> Pulang
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="py-8 text-center text-slate-400 text-xs">Belum ada riwayat presensi</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right: Riwayat Kegiatan Saya -->
                <div class="glass rounded-2xl sm:rounded-3xl p-4 sm:p-6 shadow-soft border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3 sm:pb-4 mb-3 sm:mb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-100/70 text-emerald-700 flex items-center justify-center font-bold flex-shrink-0">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-bold text-slate-800">Riwayat Kegiatan Saya</h3>
                                    <p class="text-[10px] sm:text-xs text-slate-400">5 laporan aktivitas kinerja terkini Anda</p>
                                </div>
                            </div>
                            <a href="{{ route('kegiatan.index') }}" class="text-xs font-bold text-teal-600 hover:text-teal-700 hover:underline flex items-center gap-1 px-2 py-1 rounded-lg hover:bg-teal-50 transition">
                                Lihat Semua
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse($myRecentKegiatan as $kg)
                                <div class="py-2.5 sm:py-3 flex items-start justify-between gap-2.5 sm:gap-3 hover:bg-slate-50/60 px-1 sm:px-2 rounded-xl transition-colors">
                                    <div class="flex items-start gap-2.5 sm:gap-3 min-w-0 flex-1">
                                        @if(!empty($kg->nama_disave))
                                            <a href="{{ asset('storage/kegiatan/' . $kg->nama_disave) }}" target="_blank" class="block flex-shrink-0 group" title="Lihat Foto Dokumentasi">
                                                <img 
                                                    src="{{ asset('storage/kegiatan/' . $kg->nama_disave) }}" 
                                                    class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl object-cover border border-slate-200 shadow-2xs group-hover:scale-110 transition" 
                                                    alt="Dokumentasi"
                                                    onerror="this.onerror=null; this.parentElement.style.display='none';"
                                                >
                                            </a>
                                        @endif
                                        <div class="min-w-0 space-y-1 flex-1">
                                            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                                <p class="text-xs sm:text-sm font-bold text-slate-800">
                                                    {{ \Carbon\Carbon::parse($kg->tanggal)->translatedFormat('d M Y') }}
                                                </p>
                                                <span class="text-[10px] sm:text-[11px] text-teal-700 font-mono font-bold bg-teal-50 px-1.5 py-0.5 rounded border border-teal-200/60">
                                                    {{ substr($kg->jam_mulai, 0, 5) }} - {{ substr($kg->jam_selesai, 0, 5) }}
                                                </span>
                                            </div>
                                            <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                                {{ $kg->kegiatan }}
                                            </p>
                                            @if($kg->tempat)
                                                <p class="text-[11px] text-slate-400 flex items-center gap-1">
                                                    <svg class="w-3 h-3 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                                    <span class="truncate">{{ $kg->tempat }}</span>
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 pt-0.5">
                                        @if($kg->verif == 1)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                ✓ Selesai
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                ⏳ Pending
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="py-8 text-center text-slate-400 text-xs">Belum ada laporan kegiatan</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>
