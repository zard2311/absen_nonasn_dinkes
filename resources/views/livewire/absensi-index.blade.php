<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Riwayat Presensi</h2>
                @if($isAdminUptd ?? false)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-teal-50 border border-teal-200 text-teal-800 text-xs font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                        {{ $userLokasiNama ?? 'UPTD / RS' }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-purple-50 border border-purple-200 text-purple-800 text-xs font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                        Seluruh Jawa Barat (Super Admin)
                    </span>
                @endif
            </div>
            <p class="text-sm text-slate-500 mt-0.5 font-medium">
                {{ ($isAdminUptd ?? false) ? 'Pantau & rekap data kehadiran pegawai di lingkungan ' . ($userLokasiNama ?? 'UPTD / RS') : 'Pantau & rekap data kehadiran seluruh pegawai dinas dan faskes se-Jawa Barat' }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('laporan-absensi.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-500 hover:to-teal-400 text-white rounded-xl text-xs sm:text-sm font-bold transition shadow-md shadow-teal-500/25 hover:scale-105 cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Laporan PDF
            </a>
        </div>
    </div>

    {{-- Stat Chips --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="glass rounded-2xl px-5 py-4 border border-slate-200/80 flex items-center gap-4 shadow-soft">
            <div class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-700 flex-shrink-0 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Rekaman</p>
                <p class="text-2xl font-extrabold text-slate-800 tracking-tight">{{ number_format($totalAbsen) }}</p>
            </div>
        </div>
        <div class="glass rounded-2xl px-5 py-4 border border-emerald-200/60 bg-emerald-50/60 flex items-center gap-4 shadow-soft">
            <div class="w-11 h-11 rounded-xl bg-emerald-100 border border-emerald-200 flex items-center justify-center text-emerald-700 flex-shrink-0 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Absen Masuk</p>
                <p class="text-2xl font-extrabold text-emerald-700 tracking-tight">{{ number_format($totalMasuk) }}</p>
            </div>
        </div>
        <div class="glass rounded-2xl px-5 py-4 border border-rose-200/60 bg-rose-50/60 flex items-center gap-4 shadow-soft">
            <div class="w-11 h-11 rounded-xl bg-rose-100 border border-rose-200 flex items-center justify-center text-rose-700 flex-shrink-0 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-rose-600 uppercase tracking-wider">Absen Keluar</p>
                <p class="text-2xl font-extrabold text-rose-700 tracking-tight">{{ number_format($totalKeluar) }}</p>
            </div>
        </div>
    </div>

    {{-- Alert Banner Notifikasi --}}
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-transition class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2.5">
                <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs">✓</span>
                <span class="text-xs font-bold">{{ session('success') }}</span>
            </div>
            <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 text-xs font-bold cursor-pointer">&times;</button>
        </div>
    @endif
    @if (session()->has('error'))
        <div x-data="{ show: true }" x-show="show" x-transition class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2.5">
                <span class="w-7 h-7 rounded-lg bg-rose-600 text-white flex items-center justify-center font-bold text-xs">⚠️</span>
                <span class="text-xs font-bold">{{ session('error') }}</span>
            </div>
            <button @click="show = false" class="text-rose-500 hover:text-rose-700 text-xs font-bold cursor-pointer">&times;</button>
        </div>
    @endif

    {{-- Banner Notifikasi Validasi Dinas Luar --}}
    @if(($totalDinasPending ?? 0) > 0)
        <div class="p-3.5 rounded-2xl bg-gradient-to-r from-amber-50 via-orange-50 to-amber-50 border border-amber-200/90 text-amber-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-sm shadow-sm flex-shrink-0 animate-bounce">
                    ✈️
                </div>
                <div>
                    <p class="text-xs font-bold text-amber-900">
                        Terdapat <span class="underline decoration-amber-500 decoration-2 font-black">{{ $totalDinasPending }} presensi Perjalanan Dinas</span> yang membutuhkan validasi Admin.
                    </p>
                    <p class="text-[11px] text-amber-700">Periksa nomor SPT, foto swafoto, dan tujuan penugasan sebelum menyetujui.</p>
                </div>
            </div>
            <button
                type="button"
                wire:click="showPendingDinas"
                class="px-3.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-sm transition active:scale-95 cursor-pointer whitespace-nowrap self-end sm:self-auto"
            >
                Lihat Yang Menunggu
            </button>
        </div>
    @endif

    {{-- Banner Notifikasi Pengajuan Cuti --}}
    @if(($totalCutiPending ?? 0) > 0)
        <div class="p-3.5 rounded-2xl bg-gradient-to-r from-violet-50 via-purple-50 to-violet-50 border border-violet-200/90 text-violet-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-violet-500 text-white flex items-center justify-center font-bold text-sm shadow-sm flex-shrink-0 animate-bounce">
                    🛎️
                </div>
                <div>
                    <p class="text-xs font-bold text-violet-900">
                        Terdapat <span class="underline decoration-violet-500 decoration-2 font-black">{{ $totalCutiPending }} pengajuan Izin & Cuti</span> yang membutuhkan persetujuan Admin.
                    </p>
                    <p class="text-[11px] text-violet-700">Segera tinjau dan proses pengajuan agar tidak tertunda.</p>
                </div>
            </div>
            <a
                href="{{ route('izin.index') }}"
                class="px-3.5 py-1.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold shadow-sm transition active:scale-95 cursor-pointer whitespace-nowrap self-end sm:self-auto"
            >
                Lihat Pengajuan
            </a>
        </div>
    @endif

    {{-- Filter Section --}}
    <div class="glass rounded-2xl p-5 border border-slate-200/80 shadow-soft space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-bold text-slate-600 uppercase tracking-wider">Filter & Pencarian</h3>
            {{-- Quick Date Chips --}}
            <div class="flex items-center gap-2">
                <button wire:click="setQuickDate('today')" class="text-xs px-3 py-1.5 rounded-full font-semibold transition-all border {{ (now()->format('Y-m-d') == $startDate && now()->format('Y-m-d') == $endDate) ? 'bg-teal-600 text-white border-teal-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:border-teal-400 hover:text-teal-600' }}">Hari Ini</button>
                <button wire:click="setQuickDate('week')" class="text-xs px-3 py-1.5 rounded-full font-semibold transition-all border bg-white text-slate-600 border-slate-200 hover:border-teal-400 hover:text-teal-600">7 Hari</button>
                <button wire:click="setQuickDate('month')" class="text-xs px-3 py-1.5 rounded-full font-semibold transition-all border bg-white text-slate-600 border-slate-200 hover:border-teal-400 hover:text-teal-600">Bulan Ini</button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            {{-- Search --}}
            <div class="md:col-span-2 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input
                    wire:model.live.debounce.400ms="search"
                    type="text"
                    placeholder="Cari nama atau NIP pegawai..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 text-slate-800 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 placeholder-slate-400 shadow-sm transition"
                />
            </div>
            {{-- Date From --}}
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Dari Tanggal</label>
                <input
                    wire:model.live="startDate"
                    type="date"
                    class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                />
            </div>
            {{-- Date To --}}
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Sampai Tanggal</label>
                <input
                    wire:model.live="endDate"
                    type="date"
                    class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                />
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            {{-- Filter Status (Masuk/Keluar) --}}
            <div class="min-w-[130px]">
                <select
                    wire:model.live="filterJenis"
                    class="w-full bg-white border border-slate-200 text-slate-700 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm font-semibold"
                >
                    <option value="">Semua Status</option>
                    <option value="masuk">🟢 Absen Masuk</option>
                    <option value="keluar">🔴 Absen Keluar</option>
                </select>
            </div>

            {{-- Filter Jenis Absen (WFO/WFH/P.Dinas) --}}
            <div class="min-w-[160px]">
                <select
                    wire:model.live="filterJenisAbsen"
                    class="w-full bg-white border border-slate-200 text-slate-700 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm font-semibold"
                >
                    <option value="">Semua Jenis Absen</option>
                    @if(isset($jenisAbsenList))
                        @foreach($jenisAbsenList as $ja)
                            <option value="{{ $ja->id }}">
                                @if((int)$ja->id === 1) 🏢 WFO (Kantor)
                                @elseif((int)$ja->id === 2) 🏠 WFH (Rumah)
                                @elseif((int)$ja->id === 3) ✈️ Perjalanan Dinas
                                @else {{ $ja->jenis_absen }}
                                @endif
                            </option>
                        @endforeach
                    @else
                        <option value="1">🏢 WFO (Kantor)</option>
                        <option value="2">🏠 WFH (Rumah)</option>
                        <option value="3">✈️ Perjalanan Dinas</option>
                    @endif
                </select>
            </div>

            {{-- Filter Jenis Shift --}}
            <div class="min-w-[180px]">
                <select
                    wire:model.live="filterShift"
                    class="w-full bg-white border border-slate-200 text-slate-700 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm font-semibold"
                >
                    <option value="">Semua Jenis Shift</option>
                    @if(isset($shiftList) && $shiftList->isNotEmpty())
                        @foreach($shiftList as $s)
                            <option value="{{ $s->jam_kerja }}">
                                ⏱️ {{ $s->jam_kerja }} ({{ substr($s->masuk, 0, 5) }} - {{ substr($s->keluar, 0, 5) }})
                            </option>
                        @endforeach
                    @else
                        <option value="Normal">☀️ Normal (07:30 - 16:00)</option>
                        <option value="Shift 1">🌅 Shift 1 (07:00 - 14:00)</option>
                        <option value="Shift 2">🌤️ Shift 2 (14:00 - 21:00)</option>
                        <option value="Shift 3">🌙 Shift 3 (21:00 - 07:00)</option>
                    @endif
                </select>
            </div>

            {{-- Filter Status Validasi Perjalanan Dinas --}}
            <div class="min-w-[170px]">
                <select
                    wire:model.live="filterValidasiDinas"
                    class="w-full bg-white border border-slate-200 text-slate-700 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm font-semibold"
                >
                    <option value="">Semua Validasi Dinas</option>
                    <option value="menunggu">⏳ P.Dinas Menunggu</option>
                    <option value="disetujui">✓ P.Dinas Disetujui</option>
                    <option value="ditolak">✗ P.Dinas Ditolak</option>
                </select>
            </div>

            {{-- Filter Lokasi (Khusus Super Admin) --}}
            @if($isSuperAdmin && isset($lokasiList) && $lokasiList->isNotEmpty())
            <div class="min-w-[180px]">
                <select
                    wire:model.live="filterLokasi"
                    class="w-full bg-white border border-slate-200 text-slate-700 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm font-semibold"
                >
                    <option value="">🏢 Semua Lokasi</option>
                    @foreach($lokasiList as $lok)
                        <option value="{{ $lok->id }}">{{ $lok->jenis_lokasi }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <button
                wire:click="resetFilter"
                class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-600 rounded-xl text-xs font-bold transition shadow-sm"
                title="Reset semua filter"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                Reset
            </button>
        </div>
    </div>

    {{-- Table Section --}}
    <div class="glass rounded-2xl border border-slate-200/80 overflow-hidden shadow-soft relative">
        {{-- Livewire Loading Overlay --}}
        <div wire:loading.flex class="absolute inset-0 bg-white/60 backdrop-blur-sm z-10 items-center justify-center rounded-2xl">
            <div class="flex flex-col items-center gap-3">
                <svg class="animate-spin h-8 w-8 text-teal-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-xs font-semibold text-slate-500">Memuat data...</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-700">
                <thead class="text-[10.5px] text-slate-500 uppercase tracking-wider bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="px-2.5 py-3 font-bold">#</th>
                        <th class="px-2.5 py-3 font-bold">Tanggal & Jam</th>
                        <th class="px-2.5 py-3 font-bold">Pegawai</th>
                        <th class="px-2.5 py-3 font-bold">Jenis Shift</th>
                        <th class="px-2.5 py-3 font-bold">Jenis Absen</th>
                        <th class="px-2.5 py-3 font-bold">Status</th>
                        <th class="px-2.5 py-3 font-bold text-center">Swafoto</th>
                        <th class="px-2.5 py-3 font-bold text-center">Lokasi</th>
                        <th class="px-2.5 py-3 font-bold text-center">Aksi / Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($absensi as $absen)
                        <tr class="hover:bg-teal-50/40 transition-colors duration-150">
                            <td class="px-2.5 py-3 text-xs text-slate-400 font-medium">{{ $absensi->firstItem() + $loop->index }}</td>
                            <td class="px-2.5 py-3 whitespace-nowrap">
                                <div class="font-bold text-slate-800 text-xs sm:text-sm">{{ \Carbon\Carbon::parse($absen->tanggal)->format('d M Y') }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5 font-medium flex items-center gap-1">
                                    <svg class="w-3 h-3 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $absen->jam }}
                                </div>
                            </td>
                            <td class="px-2.5 py-3">
                                <div class="flex items-center gap-2 max-w-[175px]">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-tr from-teal-400 to-emerald-400 text-white font-bold text-[11px] flex items-center justify-center flex-shrink-0 shadow-sm">
                                        {{ strtoupper(substr($absen->pegawai->nama ?? $absen->nama ?? 'P', 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-800 text-xs leading-tight truncate" title="{{ $absen->pegawai->nama ?? $absen->nama }}">{{ $absen->pegawai->nama ?? $absen->nama }}</p>
                                        <p class="text-[10.5px] text-teal-600 font-medium truncate">{{ $absen->pegawai->nip ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-2.5 py-3 whitespace-nowrap">
                                @php
                                    $shiftInfo = $absen->shift_info;
                                @endphp
                                <div class="space-y-1">
                                    @if($shiftInfo['color'] === 'purple')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200/80 rounded-full shadow-2xs">
                                            <span>{{ $shiftInfo['icon'] }}</span> {{ $shiftInfo['nama'] }}
                                        </span>
                                    @elseif($shiftInfo['color'] === 'amber')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/80 rounded-full shadow-2xs">
                                            <span>{{ $shiftInfo['icon'] }}</span> {{ $shiftInfo['nama'] }}
                                        </span>
                                    @elseif($shiftInfo['color'] === 'blue')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200/80 rounded-full shadow-2xs">
                                            <span>{{ $shiftInfo['icon'] }}</span> {{ $shiftInfo['nama'] }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200 rounded-full shadow-2xs">
                                            <span>{{ $shiftInfo['icon'] }}</span> {{ $shiftInfo['nama'] }}
                                        </span>
                                    @endif
                                    <div class="text-[10.5px] text-slate-500 font-mono flex items-center gap-1">
                                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        {{ $shiftInfo['jam_range'] }}
                                        @if($shiftInfo['is_lintas'])
                                            <span class="text-[9px] px-1 py-0.5 bg-purple-100 text-purple-800 rounded font-bold" title="Shift lintas hari keesokan harinya">Lintas Hari</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-2.5 py-3">
                                @if((int)$absen->jnsAbsen === 3)
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-1 flex-wrap">
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[11px] font-black bg-blue-50 text-blue-700 border border-blue-200 rounded-full shadow-2xs">
                                                ✈️ P.Dinas
                                            </span>
                                            @if(($absen->status_validasi ?? 'disetujui') === 'menunggu')
                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 rounded-md">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Menunggu
                                                </span>
                                            @elseif(($absen->status_validasi ?? 'disetujui') === 'disetujui')
                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-md">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Valid
                                                </span>
                                            @elseif(($absen->status_validasi ?? 'disetujui') === 'ditolak')
                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 text-[10px] font-bold bg-rose-50 text-rose-800 border border-rose-200 rounded-md" title="{{ $absen->catatan_validasi ?? 'Ditolak' }}">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Ditolak
                                                </span>
                                            @endif
                                        </div>
                                        @if($absen->dinas_info)
                                            <div class="text-[10.5px] text-slate-600 leading-tight">
                                                <p class="font-bold text-slate-700 truncate max-w-[145px]" title="{{ $absen->dinas_info['tujuan'] }}">
                                                    📍 {{ $absen->dinas_info['tujuan'] }}
                                                </p>
                                                <p class="text-[10px] text-slate-400 font-mono truncate max-w-[145px]">
                                                    SPT: {{ $absen->dinas_info['spt'] }}
                                                </p>
                                            </div>
                                        @endif
                                        @if(!empty($absen->catatan_validasi) && ($absen->status_validasi ?? '') === 'ditolak')
                                            <p class="text-[10px] text-rose-600 italic truncate max-w-[145px]">Alasan: {{ $absen->catatan_validasi }}</p>
                                        @endif
                                    </div>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-bold bg-teal-50 text-teal-700 border border-teal-200/80 rounded-full">
                                        {{ $absen->jenisAbsen->jenis_absen ?? 'WFO' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-2.5 py-3">
                                @if($absen->jenis == 'masuk')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200/80 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Keluar
                                    </span>
                                @endif
                            </td>
                            <td class="px-2.5 py-3 text-center">
                                @if(!empty($absen->nama_disimpan))
                                    <div class="flex items-center justify-center">
                                        <a 
                                            href="{{ route('media.absen', $absen->nama_disimpan) }}" 
                                            target="_blank" 
                                            class="group relative inline-block cursor-pointer"
                                            title="Klik untuk melihat foto selfie"
                                        >
                                            <img
                                                src="{{ route('media.absen', $absen->nama_disimpan) }}"
                                                alt="Swafoto"
                                                class="w-10 h-10 rounded-xl object-cover border-2 border-teal-500 shadow-sm group-hover:scale-125 transition-all duration-200"
                                                loading="lazy"
                                                onerror="this.onerror=null; this.parentElement.innerHTML='<span class=\'px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-400\'>Tanpa Berkas</span>';"
                                            >
                                        </a>
                                    </div>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-400">
                                        Tanpa Foto
                                    </span>
                                @endif
                            </td>
                            <td class="px-2.5 py-3 text-center">
                                @if($absen->lat && $absen->lng)
                                    <a href="https://maps.google.com/?q={{ $absen->lat }},{{ $absen->lng }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold text-teal-600 hover:text-white bg-teal-50 hover:bg-teal-600 border border-teal-200/80 hover:border-teal-600 transition-all shadow-sm">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        Peta
                                    </a>
                                @else
                                    <span class="text-[11px] text-slate-400 font-medium italic">-</span>
                                @endif
                            </td>
                            <td class="px-2.5 py-3 text-center whitespace-nowrap">
                                @if((int)$absen->jnsAbsen === 3)
                                    @if(($absen->status_validasi ?? 'disetujui') === 'menunggu')
                                        <div class="inline-flex items-center gap-1.5">
                                            <button
                                                type="button"
                                                wire:click="validasiDinas({{ $absen->id }})"
                                                wire:loading.attr="disabled"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 shadow-xs transition active:scale-95 cursor-pointer"
                                                title="Setujui Perjalanan Dinas"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                Setujui
                                            </button>
                                            <button
                                                type="button"
                                                @click="$dispatch('open-tolak-dinas', { id: {{ $absen->id }} })"
                                                wire:loading.attr="disabled"
                                                class="inline-flex items-center gap-1 px-2 py-1.5 rounded-lg text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition active:scale-95 cursor-pointer"
                                                title="Tolak Perjalanan Dinas"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                Tolak
                                            </button>
                                        </div>
                                    @elseif(($absen->status_validasi ?? 'disetujui') === 'disetujui')
                                        <div class="inline-flex items-center gap-1.5">
                                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-bold text-emerald-800 bg-emerald-50 border border-emerald-200">
                                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                Tervalidasi
                                            </span>
                                            <button
                                                type="button"
                                                wire:click="batalValidasiDinas({{ $absen->id }})"
                                                wire:loading.attr="disabled"
                                                class="text-[10px] text-slate-400 hover:text-slate-600 underline cursor-pointer"
                                                title="Batalkan validasi"
                                            >
                                                Batal
                                            </button>
                                        </div>
                                    @elseif(($absen->status_validasi ?? 'disetujui') === 'ditolak')
                                        <div class="inline-flex items-center gap-1.5">
                                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[11px] font-bold text-rose-800 bg-rose-50 border border-rose-200">
                                                <svg class="w-3 h-3 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                Ditolak
                                            </span>
                                            <button
                                                type="button"
                                                wire:click="validasiDinas({{ $absen->id }})"
                                                wire:loading.attr="disabled"
                                                class="text-[10px] text-teal-600 hover:text-teal-800 underline font-semibold cursor-pointer"
                                                title="Setujui ulang"
                                            >
                                                Setujui
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-xs text-slate-400 font-medium">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-16 text-center bg-slate-50/60">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <p class="font-bold text-slate-600">Tidak ada data presensi</p>
                                    <p class="text-sm text-slate-400">Coba ubah rentang tanggal atau filter pencarian</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row items-center justify-between gap-3">
            @if($absensi->hasPages())
                <p class="text-xs text-slate-500 font-medium">
                    Menampilkan <span class="font-bold text-slate-700">{{ $absensi->firstItem() }}</span> – <span class="font-bold text-slate-700">{{ $absensi->lastItem() }}</span> dari <span class="font-bold text-slate-700">{{ number_format($absensi->total()) }}</span> data
                </p>
            @endif
            {{ $absensi->links() }}
        </div>
    </div>

    {{-- ========================================================= --}}
    {{--  MODAL KONFIRMASI TOLAK PERJALANAN DINAS                   --}}
    {{-- ========================================================= --}}
    <div
        x-data="{
            showModal: false,
            idAbsen: null,
            alasan: '',
            openTolak(id) { this.idAbsen = id; this.alasan = ''; this.showModal = true; },
            async konfirmasiTolak() {
                if (!this.idAbsen) return;
                await $wire.tolakDinas(this.idAbsen, this.alasan);
                this.showModal = false;
                this.idAbsen = null;
                this.alasan = '';
            }
        }"
        @open-tolak-dinas.window="openTolak($event.detail.id)"
    >
        <div
            x-show="showModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[9999] flex items-center justify-center px-4"
            style="display:none; background:rgba(15,23,42,0.6); backdrop-filter:blur(4px);"
            @click.self="showModal = false"
        >
            <div
                x-show="showModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90"
                class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden"
            >
                {{-- Header --}}
                <div class="flex items-center gap-3 px-6 py-5 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-black text-slate-800 text-base">Tolak Presensi Perjalanan Dinas</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Berikan alasan penolakan agar pegawai mengetahui</p>
                    </div>
                    <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Body --}}
                <div class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Alasan Penolakan <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <textarea
                            x-model="alasan"
                            rows="3"
                            placeholder="Contoh: Nomor SPT tidak valid, foto tidak sesuai lokasi penugasan, dll."
                            class="w-full text-sm border border-slate-200 rounded-xl px-4 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:border-rose-400 resize-none"
                        ></textarea>
                    </div>
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs">
                        ⚠️ Presensi yang ditolak akan berstatus <strong>Ditolak</strong> dan Admin masih bisa menyetujui ulang jika diperlukan.
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex gap-3 justify-end">
                    <button @click="showModal = false"
                        class="px-4 py-2 text-sm font-semibold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button @click="konfirmasiTolak()"
                        class="px-5 py-2 text-sm font-bold text-white bg-rose-600 hover:bg-rose-500 rounded-xl shadow-sm transition active:scale-95">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636"/>
                        </svg>
                        Tolak Presensi Ini
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
