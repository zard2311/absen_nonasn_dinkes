<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Cetak Laporan Presensi</h2>
            <p class="text-sm text-slate-500 mt-0.5 font-medium">Export dan cetak rekapitulasi data kehadiran resmi dalam format PDF</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-teal-50 text-teal-700 border border-teal-200/70 text-xs font-bold shadow-sm">
                <svg class="w-4 h-4 text-teal-600" fill="currentColor" viewBox="0 0 24 24"><path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20M10.92,12.31C10.68,11.54 10.15,9.08 11.55,9.08C12.95,9.08 12.03,11.54 11.59,12.31C11.94,13.14 12.96,14.89 12.39,15.5C11.85,16.09 10.5,16.19 10.06,15.09C9.77,14.4 9.29,13.64 10.92,12.31M13.55,15.16C13.33,15.54 12.84,15.77 12.27,15.77H12.04C11.44,15.77 11.05,15.45 10.89,15.16L11.03,14.97C11.17,15.2 11.47,15.37 11.82,15.37C12.17,15.37 12.5,15.2 12.63,14.97L13.55,15.16Z"/></svg>
                Format Standar A4
            </span>
        </div>
    </div>

    {{-- Segmented Tab Navigation (Hanya tampil untuk Administrator) --}}
    @if($isAdmin)
        <div class="glass p-1.5 rounded-2xl border border-slate-200/80 shadow-soft inline-flex gap-1.5">
            <button
                type="button"
                wire:click="setTab('perorangan')"
                class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all {{ $tab === 'perorangan' ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25 scale-100' : 'text-slate-600 hover:text-teal-700 hover:bg-slate-100/70' }}"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Cetak Perorangan (Individu)
            </button>

            <button
                type="button"
                wire:click="setTab('lokasi')"
                class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all {{ $tab === 'lokasi' ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25 scale-100' : 'text-slate-600 hover:text-teal-700 hover:bg-slate-100/70' }}"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Cetak Per Tempat / Lokasi Kerja
            </button>
        </div>
    @endif

    {{-- TAB 1: PERORANGAN --}}
    @if($tab === 'perorangan')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Form Konfigurasi Cetak --}}
            <div class="glass p-6 rounded-3xl border border-slate-200/80 shadow-soft space-y-6 lg:col-span-1">
                <div>
                    <h3 class="text-base font-extrabold text-slate-800 tracking-tight">
                        {{ $isAdmin ? 'Pengaturan Laporan Pegawai' : 'Pengaturan Laporan Presensi Anda' }}
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isAdmin ? 'Pilih nama pegawai dan rentang tanggal yang ingin dicetak' : 'Tentukan rentang tanggal untuk mengunduh rekap kehadiran Anda' }}
                    </p>
                </div>

                @if($isAdmin)
                    {{-- Filter Lokasi Pegawai (Khusus Super Admin) --}}
                    @if($isSuperAdmin && isset($lokasiList) && count($lokasiList) > 0)
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Filter Lokasi Pegawai</label>
                            <select
                                wire:model.live="filterLokasiPegawai"
                                class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm font-semibold"
                            >
                                <option value="">🏢 Semua Lokasi</option>
                                @foreach($lokasiList as $lok)
                                    <option value="{{ $lok->id }}">{{ $lok->jenis_lokasi }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    {{-- Cari / Pilih Pegawai (Khusus Admin) --}}
                    <div class="space-y-2 relative">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Cari &amp; Pilih Pegawai</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input
                                type="text"
                                wire:model.live.debounce.300ms="searchPegawai"
                                placeholder="Ketik nama atau NIP..."
                                class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 placeholder-slate-400 shadow-sm"
                            >
                        </div>

                        {{-- Dropdown Auto Complete Results --}}
                        @if(count($pegawaiCandidates) > 0)
                            <div class="absolute left-0 right-0 top-full mt-1 bg-white border border-slate-200 rounded-2xl shadow-xl z-30 max-h-56 overflow-y-auto divide-y divide-slate-100">
                                @foreach($pegawaiCandidates as $cand)
                                    <button
                                        type="button"
                                        wire:click="selectPegawai({{ $cand->id }})"
                                        class="w-full text-left px-4 py-2.5 hover:bg-teal-50 transition flex items-center justify-between group cursor-pointer"
                                    >
                                        <div>
                                            <p class="text-xs font-bold text-slate-800 group-hover:text-teal-700">{{ $cand->nama }}</p>
                                            <p class="text-[11px] text-slate-400 font-mono">{{ $cand->nip ?: 'NIP -' }}</p>
                                        </div>
                                        <span class="text-xs text-teal-600 font-bold opacity-0 group-hover:opacity-100 transition">Pilih &rarr;</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    {{-- Status Banner Khusus Pegawai Biasa --}}
                    <div class="p-3.5 rounded-2xl bg-teal-50/80 border border-teal-200/80 text-teal-900 text-xs flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="font-extrabold">Laporan Presensi Pribadi</span>
                        </div>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-white text-teal-800 border border-teal-200 shadow-2xs">
                            Data Pribadi
                        </span>
                    </div>
                @endif

                {{-- Kartu Pegawai Terpilih --}}
                @if($selectedPegawai)
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-teal-50/80 to-emerald-50/50 border border-teal-200/70 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-tr from-teal-600 to-emerald-500 text-white font-bold flex items-center justify-center text-sm shadow-md shadow-teal-500/20 flex-shrink-0">
                                {{ strtoupper(substr($selectedPegawai->nama, 0, 2)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-bold text-slate-800 truncate">{{ $selectedPegawai->nama }}</h4>
                                <p class="text-xs text-slate-500 font-mono mt-0.5 truncate">{{ $selectedPegawai->nip ?? 'NIP: -' }}</p>
                                <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded bg-teal-100/70 text-teal-800 border border-teal-200/60">
                                    {{ $selectedPegawai->nama_lokasi ?? 'Lokasi: -' }}
                                </span>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-t border-teal-200/60 grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Jabatan</span>
                                <p class="font-semibold text-slate-700 truncate">{{ $selectedPegawai->nama_jabatan ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Unit Kerja</span>
                                <p class="font-semibold text-slate-700 truncate">{{ $selectedPegawai->nama_unitkerja ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Rentang Tanggal --}}
                <div class="space-y-3">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Rentang Tanggal Laporan</label>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 block mb-1">DARI</span>
                            <input
                                type="date"
                                wire:model.live="pegawaiDari"
                                class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                            >
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 block mb-1">SAMPAI</span>
                            <input
                                type="date"
                                wire:model.live="pegawaiSampai"
                                class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                            >
                        </div>
                    </div>

                    {{-- Quick buttons --}}
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <button type="button" wire:click="setPeriodePegawai('month')" class="px-2.5 py-1 text-[11px] font-bold rounded-lg border border-slate-200 hover:bg-teal-50 hover:text-teal-700 hover:border-teal-300 transition">Bulan Ini</button>
                        <button type="button" wire:click="setPeriodePegawai('last_month')" class="px-2.5 py-1 text-[11px] font-bold rounded-lg border border-slate-200 hover:bg-teal-50 hover:text-teal-700 hover:border-teal-300 transition">Bulan Lalu</button>
                        <button type="button" wire:click="setPeriodePegawai('week')" class="px-2.5 py-1 text-[11px] font-bold rounded-lg border border-slate-200 hover:bg-teal-50 hover:text-teal-700 hover:border-teal-300 transition">7 Hari</button>
                        <button type="button" wire:click="setPeriodePegawai('today')" class="px-2.5 py-1 text-[11px] font-bold rounded-lg border border-slate-200 hover:bg-teal-50 hover:text-teal-700 hover:border-teal-300 transition">Hari Ini</button>
                    </div>
                </div>

                {{-- Action Button --}}
                <div class="pt-2">
                    <a
                        href="{{ $urlPdfPegawai }}"
                        target="_blank"
                        class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 via-teal-500 to-emerald-500 hover:from-teal-500 hover:to-emerald-400 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-teal-500/25 transition-all hover:scale-[1.02] cursor-pointer text-sm"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Cetak Laporan PDF
                    </a>
                    <p class="text-[11px] text-slate-400 text-center mt-2 font-medium">Dokumen akan terbuka di tab baru dan siap diunduh / dicetak</p>
                </div>
            </div>

            {{-- Pratinjau Rekaman Presensi Pegawai --}}
            <div class="space-y-4 lg:col-span-2">
                {{-- Quick Metrics --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="glass p-4 rounded-2xl border border-slate-200/80 shadow-soft flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase">Total Hadir (Masuk)</span>
                            <p class="text-xl font-extrabold text-slate-800">{{ $statsPegawai['total_masuk'] }} <span class="text-xs font-semibold text-slate-400">kali</span></p>
                        </div>
                    </div>

                    <div class="glass p-4 rounded-2xl border border-slate-200/80 shadow-soft flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase">Total Absen Pulang</span>
                            <p class="text-xl font-extrabold text-slate-800">{{ $statsPegawai['total_keluar'] }} <span class="text-xs font-semibold text-slate-400">kali</span></p>
                        </div>
                    </div>
                </div>

                {{-- Tabel Pratinjau --}}
                <div class="glass rounded-3xl border border-slate-200/80 overflow-hidden shadow-soft">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-extrabold text-slate-800">Pratinjau Catatan Presensi</h4>
                            <p class="text-xs text-slate-400 font-medium">Menampilkan catatan dalam rentang tanggal yang dipilih</p>
                        </div>
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                            {{ count($previewPegawaiAbsen) }} Rekaman
                        </span>
                    </div>

                    <div class="overflow-x-auto max-h-[460px]">
                        <table class="w-full text-xs text-left text-slate-700">
                            <thead class="text-[10px] uppercase bg-slate-50/80 text-slate-500 border-b border-slate-200 sticky top-0">
                                <tr>
                                    <th class="px-4 py-3 font-bold">Tanggal</th>
                                    <th class="px-4 py-3 font-bold">Jam</th>
                                    <th class="px-4 py-3 font-bold">Jenis</th>
                                    <th class="px-4 py-3 font-bold">Lokasi / GPS</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($previewPegawaiAbsen as $log)
                                    <tr class="hover:bg-teal-50/40 transition">
                                        <td class="px-4 py-2.5 font-bold text-slate-800 whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($log->tanggal)->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="px-4 py-2.5 font-mono font-bold text-teal-700">
                                            {{ substr($log->jam, 0, 5) }}
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <div class="flex items-center gap-1 flex-wrap">
                                                @if($log->jenis === 'masuk')
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                        Masuk
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                                        Pulang
                                                    </span>
                                                @endif

                                                @if((int)($log->jnsAbsen ?? 1) === 3)
                                                    @if(($log->status_validasi ?? 'disetujui') === 'menunggu')
                                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300">
                                                            ⏳ Dinas (Menunggu)
                                                        </span>
                                                    @elseif(($log->status_validasi ?? 'disetujui') === 'ditolak')
                                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 border border-rose-300">
                                                            ❌ Dinas (Ditolak)
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 border border-blue-300">
                                                            ✓ Dinas (Sah)
                                                        </span>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-2.5 text-slate-500 font-mono text-[11px] truncate max-w-xs">
                                            {{ $log->batasan ?: ($log->lat . ', ' . $log->lng) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-12 text-center text-slate-400">
                                            <p class="font-bold text-slate-600">Tidak ada data presensi pada rentang tanggal ini</p>
                                            <p class="text-xs mt-1">Silakan sesuaikan tanggal atau pilih pegawai lain</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- TAB 2: PER LOKASI KERJA (Khusus Administrator) --}}
    @if($isAdmin && $tab === 'lokasi')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Form Konfigurasi Cetak Lokasi --}}
            <div class="glass p-6 rounded-3xl border border-slate-200/80 shadow-soft space-y-6 lg:col-span-1">
                <div>
                    <h3 class="text-base font-extrabold text-slate-800 tracking-tight">Pengaturan Rekap Lokasi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih lokasi kerja dan rentang tanggal untuk laporan rekapitulasi</p>
                </div>

                {{-- Pilih Lokasi --}}
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Tempat / Lokasi Kerja</label>
                    @if($isAdminUptd ?? false)
                        <div class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 font-bold flex items-center justify-between shadow-2xs">
                            <span>{{ $userLokasiNama ?? 'UPTD / RS' }}</span>
                            <span class="text-xs text-teal-700 bg-teal-100 px-2.5 py-0.5 rounded-lg font-extrabold">Khusus Lokasi Anda</span>
                        </div>
                    @else
                        <select
                            wire:model.live="selectedLokasiId"
                            class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                        >
                            @foreach($lokasiList as $lok)
                                <option value="{{ $lok->id }}">{{ $lok->jenis_lokasi }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>

                {{-- Info Lokasi Terpilih --}}
                @if($selectedLokasi)
                    <div class="p-4 rounded-2xl bg-teal-50/80 border border-teal-200/70 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-teal-600 text-white flex items-center justify-center shadow-md shadow-teal-500/20 flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-teal-700 uppercase">Lokasi Terpilih</span>
                                <h4 class="text-sm font-extrabold text-slate-800">{{ $selectedLokasi->jenis_lokasi }}</h4>
                                <p class="text-xs text-slate-500 font-semibold mt-0.5">{{ number_format($statsLokasi['total_pegawai']) }} Pegawai Terdaftar</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Rentang Tanggal --}}
                <div class="space-y-3">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Rentang Tanggal</label>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 block mb-1">DARI</span>
                            <input
                                type="date"
                                wire:model.live="lokasiDari"
                                class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                            >
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 block mb-1">SAMPAI</span>
                            <input
                                type="date"
                                wire:model.live="lokasiSampai"
                                class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                            >
                        </div>
                    </div>

                    {{-- Quick buttons --}}
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <button type="button" wire:click="setPeriodeLokasi('month')" class="px-2.5 py-1 text-[11px] font-bold rounded-lg border border-slate-200 hover:bg-teal-50 hover:text-teal-700 hover:border-teal-300 transition">Bulan Ini</button>
                        <button type="button" wire:click="setPeriodeLokasi('last_month')" class="px-2.5 py-1 text-[11px] font-bold rounded-lg border border-slate-200 hover:bg-teal-50 hover:text-teal-700 hover:border-teal-300 transition">Bulan Lalu</button>
                        <button type="button" wire:click="setPeriodeLokasi('week')" class="px-2.5 py-1 text-[11px] font-bold rounded-lg border border-slate-200 hover:bg-teal-50 hover:text-teal-700 hover:border-teal-300 transition">7 Hari</button>
                        <button type="button" wire:click="setPeriodeLokasi('today')" class="px-2.5 py-1 text-[11px] font-bold rounded-lg border border-slate-200 hover:bg-teal-50 hover:text-teal-700 hover:border-teal-300 transition">Hari Ini</button>
                    </div>
                </div>

                {{-- Action Button --}}
                <div class="pt-2">
                    <a
                        href="{{ $urlPdfLokasi }}"
                        target="_blank"
                        class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 via-teal-500 to-emerald-500 hover:from-teal-500 hover:to-emerald-400 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-teal-500/25 transition-all hover:scale-[1.02] cursor-pointer text-sm"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Cetak Rekap Lokasi PDF
                    </a>
                    <p class="text-[11px] text-slate-400 text-center mt-2 font-medium">Format tabel landscape resmi A4 dengan rekapitulasi per pegawai</p>
                </div>
            </div>

            {{-- Ringkasan & Pegawai di Lokasi --}}
            <div class="space-y-4 lg:col-span-2">
                {{-- 3 KPI Metrics Lokasi --}}
                <div class="grid grid-cols-3 gap-3">
                    <div class="glass p-4 rounded-2xl border border-slate-200/80 shadow-soft">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Pegawai Lokasi</span>
                        <p class="text-xl font-extrabold text-slate-800 mt-1">{{ number_format($statsLokasi['total_pegawai']) }}</p>
                    </div>
                    <div class="glass p-4 rounded-2xl border border-teal-200/60 bg-teal-50/50 shadow-soft">
                        <span class="text-[10px] font-bold text-teal-700 uppercase tracking-wider block">Kehadiran (Masuk)</span>
                        <p class="text-xl font-extrabold text-teal-700 mt-1">{{ number_format($statsLokasi['total_masuk']) }}</p>
                    </div>
                    <div class="glass p-4 rounded-2xl border border-blue-200/60 bg-blue-50/50 shadow-soft">
                        <span class="text-[10px] font-bold text-blue-700 uppercase tracking-wider block">Presensi Pulang</span>
                        <p class="text-xl font-extrabold text-blue-700 mt-1">{{ number_format($statsLokasi['total_keluar']) }}</p>
                    </div>
                </div>

                {{-- Tabel Daftar Pegawai Terdaftar di Lokasi --}}
                <div class="glass rounded-3xl border border-slate-200/80 overflow-hidden shadow-soft">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-extrabold text-slate-800">Daftar Pegawai di Lokasi Kerja Ini</h4>
                            <p class="text-xs text-slate-400 font-medium">Pegawai yang akan dicetak pada lembar rekapitulasi</p>
                        </div>
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-teal-50 text-teal-700 border border-teal-200/60">
                            {{ count($previewLokasiList) }} Pegawai Ditampilkan
                        </span>
                    </div>

                    <div class="overflow-x-auto max-h-[460px]">
                        <table class="w-full text-xs text-left text-slate-700">
                            <thead class="text-[10px] uppercase bg-slate-50/80 text-slate-500 border-b border-slate-200 sticky top-0">
                                <tr>
                                    <th class="px-4 py-3 font-bold">#</th>
                                    <th class="px-4 py-3 font-bold">Nama Pegawai</th>
                                    <th class="px-4 py-3 font-bold">NIP / ID</th>
                                    <th class="px-4 py-3 font-bold">Unit Kerja</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($previewLokasiList as $idx => $peg)
                                    <tr class="hover:bg-teal-50/40 transition">
                                        <td class="px-4 py-2.5 text-slate-400 font-medium">{{ $idx + 1 }}</td>
                                        <td class="px-4 py-2.5">
                                            <p class="font-bold text-slate-800">{{ $peg->nama }}</p>
                                        </td>
                                        <td class="px-4 py-2.5 font-mono text-slate-600">
                                            {{ $peg->nip ?: '-' }}
                                        </td>
                                        <td class="px-4 py-2.5 text-slate-600">
                                            {{ $peg->nama_unitkerja ?: '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-12 text-center text-slate-400">
                                            <p class="font-bold text-slate-600">Belum ada pegawai yang terdaftar pada lokasi kerja ini</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>

