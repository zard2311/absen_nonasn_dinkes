<div
    class="space-y-6"
    x-data="{
        showExportModal: false,
        exportType: 'pdf',
        exportUrlTarget: '',
        atasanJabatan: localStorage.getItem('haimob_atasan_jabatan') || '{{ $effectiveUserId ? 'Atasan Langsung / Kepala Sub Bagian' : 'Kepala Dinas Kesehatan Provinsi Jawa Barat' }}',
        atasanNama: localStorage.getItem('haimob_atasan_nama') || '',
        atasanNip: localStorage.getItem('haimob_atasan_nip') || '',
        showAtasan2: Boolean(localStorage.getItem('haimob_atasan2_nama') || localStorage.getItem('haimob_atasan2_jabatan')),
        atasan2Jabatan: localStorage.getItem('haimob_atasan2_jabatan') || '',
        atasan2Nama: localStorage.getItem('haimob_atasan2_nama') || '',
        atasan2Nip: localStorage.getItem('haimob_atasan2_nip') || '',

        openExportModal(type, targetUrl) {
            this.exportType = type;
            this.exportUrlTarget = targetUrl;
            if (!this.atasanJabatan) {
                this.atasanJabatan = '{{ $effectiveUserId ? 'Atasan Langsung / Kepala Sub Bagian' : 'Kepala Dinas Kesehatan Provinsi Jawa Barat' }}';
            }
            this.showExportModal = true;
        },

        doExport() {
            if (this.atasanJabatan) localStorage.setItem('haimob_atasan_jabatan', this.atasanJabatan);
            if (this.atasanNama) localStorage.setItem('haimob_atasan_nama', this.atasanNama);
            if (this.atasanNip) localStorage.setItem('haimob_atasan_nip', this.atasanNip);

            if (this.showAtasan2) {
                if (this.atasan2Jabatan) localStorage.setItem('haimob_atasan2_jabatan', this.atasan2Jabatan);
                if (this.atasan2Nama) localStorage.setItem('haimob_atasan2_nama', this.atasan2Nama);
                if (this.atasan2Nip) localStorage.setItem('haimob_atasan2_nip', this.atasan2Nip);
            } else {
                localStorage.removeItem('haimob_atasan2_jabatan');
                localStorage.removeItem('haimob_atasan2_nama');
                localStorage.removeItem('haimob_atasan2_nip');
            }

            const url = new URL(this.exportUrlTarget, window.location.origin);
            if (this.atasanJabatan) url.searchParams.set('atasan_jabatan', this.atasanJabatan.trim());
            if (this.atasanNama) url.searchParams.set('atasan_nama', this.atasanNama.trim());
            if (this.atasanNip) url.searchParams.set('atasan_nip', this.atasanNip.trim());

            if (this.showAtasan2) {
                if (this.atasan2Jabatan) url.searchParams.set('atasan2_jabatan', this.atasan2Jabatan.trim());
                if (this.atasan2Nama) url.searchParams.set('atasan2_nama', this.atasan2Nama.trim());
                if (this.atasan2Nip) url.searchParams.set('atasan2_nip', this.atasan2Nip.trim());
            }

            this.showExportModal = false;
            window.open(url.toString(), '_blank');
        }
    }"
    @keydown.escape.window="showExportModal = false"
>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Laporan Kegiatan</h2>
            <p class="text-sm text-slate-500 mt-0.5 font-medium">
                @if(!$isAdmin)
                    Verifikasi dan pantau laporan kinerja kegiatan harian Anda
                @else
                    Verifikasi dan kelola laporan kinerja harian pegawai
                @endif
            </p>
        </div>
        <div class="flex items-center gap-3">
            <button
                type="button"
                @click="openExportModal('pdf', '{{ $exportPdfUrl }}')"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-red-500/20 hover:scale-105 cursor-pointer"
                title="Export ke PDF"
            >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20M10.92,12.31C10.68,11.54 10.15,9.08 11.55,9.08C12.95,9.08 12.03,11.54 11.59,12.31C11.94,13.14 12.96,14.89 12.39,15.5C11.85,16.09 10.5,16.19 10.06,15.09C9.77,14.4 9.29,13.64 10.92,12.31M13.55,15.16C13.33,15.54 12.84,15.77 12.27,15.77H12.04C11.44,15.77 11.05,15.45 10.89,15.16L11.03,14.97C11.17,15.2 11.47,15.37 11.82,15.37C12.17,15.37 12.5,15.2 12.63,14.97L13.55,15.16Z"/>
                </svg>
                @if($effectiveUserId)
                    Export PDF (Perorangan)
                @else
                    Export PDF (Semua)
                @endif
            </button>
            <button
                type="button"
                @click="openExportModal('word', '{{ $exportWordUrl }}')"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-blue-50 border border-slate-200 hover:border-blue-300 text-slate-700 hover:text-blue-700 rounded-xl text-xs font-bold transition-all shadow-sm hover:scale-105 cursor-pointer"
                title="Export ke Word"
            >
                <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20M9.65,12.35L11.5,18.36L13,14.36L14.5,18.36L16.35,12.35H15.15L14.1,16.5L12.83,12.5H11.17L9.9,16.5L8.85,12.35H9.65Z"/>
                </svg>
                Export Word
            </button>
        </div>
    </div>

    {{-- Info Banner: Status Akun / Filter Perorangan --}}
    @if(!$isAdmin)
        <div class="px-5 py-3.5 rounded-2xl bg-gradient-to-r from-teal-50 to-emerald-50/60 border border-teal-200/80 text-teal-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-teal-600 text-white font-bold flex items-center justify-center text-xs shadow-sm flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->nama ?? 'U', 0, 2)) }}
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-800">
                        Laporan Kegiatan: <span class="text-teal-700">{{ auth()->user()->nama }}</span>
                    </p>
                    <p class="text-[11px] text-slate-500 font-mono">NIP: {{ auth()->user()->nip ?: '-' }} &bull; Jabatan: {{ auth()->user()->jabatan ?: 'Pegawai' }}</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-white border border-teal-200/70 text-[11px] font-bold text-teal-700 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Default Cetak Perorangan Aktif
            </span>
        </div>
    @elseif($selectedPegawaiInfo)
        <div class="px-5 py-3.5 rounded-2xl bg-teal-50/80 border border-teal-200/80 text-teal-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-teal-600 to-emerald-500 text-white font-bold flex items-center justify-center text-xs shadow-sm flex-shrink-0">
                    {{ strtoupper(substr($selectedPegawaiInfo->nama, 0, 2)) }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded bg-teal-100 text-teal-800">Mode Perorangan</span>
                        <p class="text-xs font-bold text-slate-800">{{ $selectedPegawaiInfo->nama }}</p>
                    </div>
                    <p class="text-[11px] text-slate-500 font-mono mt-0.5">NIP: {{ $selectedPegawaiInfo->nip ?: '-' }}</p>
                </div>
            </div>
            <button
                type="button"
                wire:click="$set('filterPegawaiId', null)"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 hover:text-red-600 transition shadow-xs cursor-pointer"
            >
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                Kembali ke Semua Pegawai
            </button>
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="glass rounded-2xl px-5 py-4 border border-slate-200/80 flex items-center gap-4 shadow-soft">
            <div class="w-11 h-11 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-700 flex-shrink-0 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Kegiatan</p>
                <p class="text-2xl font-extrabold text-slate-800 tracking-tight">{{ number_format($totalKegiatan) }}</p>
            </div>
        </div>
        <div class="glass rounded-2xl px-5 py-4 border border-emerald-200/60 bg-emerald-50/60 flex items-center gap-4 shadow-soft">
            <div class="w-11 h-11 rounded-xl bg-emerald-100 border border-emerald-200 flex items-center justify-center text-emerald-700 flex-shrink-0 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Terverifikasi</p>
                <p class="text-2xl font-extrabold text-emerald-700 tracking-tight">{{ number_format($totalVerif) }}</p>
            </div>
        </div>
        <div class="glass rounded-2xl px-5 py-4 border border-amber-200/60 bg-amber-50/60 flex items-center gap-4 shadow-soft">
            <div class="w-11 h-11 rounded-xl bg-amber-100 border border-amber-200 flex items-center justify-center text-amber-700 flex-shrink-0 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">Pending Verifikasi</p>
                <p class="text-2xl font-extrabold text-amber-700 tracking-tight">{{ number_format($totalPending) }}</p>
            </div>
        </div>
    </div>

    {{-- Flash Message --}}
    @if (session()->has('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl text-sm font-semibold shadow-sm">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter & Search Card --}}
    <div class="glass rounded-2xl p-5 border border-slate-200/80 shadow-soft space-y-4">
        <div class="flex items-center justify-between flex-wrap gap-2">
            <h3 class="text-xs font-bold text-slate-600 uppercase tracking-wider">Filter &amp; Pencarian Laporan</h3>
            @if($isAdmin)
                <div class="flex items-center gap-2 text-[11px] text-slate-500">
                    <span class="inline-flex items-center gap-1 bg-blue-50 border border-blue-200 text-blue-700 rounded-lg px-2.5 py-1 font-bold">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Default filter: bulan berjalan (untuk performa optimal)
                    </span>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            {{-- Pilihan Pegawai khusus Admin --}}
            @if($isAdmin)
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">
                        Pilih Pegawai (Cetak Perorangan)
                    </label>
                    <select
                        wire:model.live="filterPegawaiId"
                        class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm font-semibold"
                    >
                        <option value="">-- Semua Pegawai (Rekap Seluruh Kegiatan) --</option>
                        @foreach($listPegawai as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->nip ?: 'NIP -' }})</option>
                        @endforeach
                    </select>
                </div>
            @endif

            {{-- Search Input --}}
            <div class="{{ $isAdmin ? 'md:col-span-2' : 'md:col-span-2' }} relative">
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kata Kunci</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input
                        wire:model.live.debounce.600ms="search"
                        type="text"
                        placeholder="Cari kegiatan, tempat, atau keterangan..."
                        class="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 text-slate-800 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 placeholder-slate-400 shadow-sm transition"
                    />
                </div>
            </div>

            {{-- Filter Tanggal Dari --}}
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Dari Tanggal</label>
                <input
                    wire:model.live="filterTanggalDari"
                    type="date"
                    class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                />
            </div>

            {{-- Filter Tanggal Sampai --}}
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Sampai Tanggal</label>
                <input
                    wire:model.live="filterTanggalSampai"
                    type="date"
                    class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                />
            </div>
        </div>

        <div class="flex items-center gap-3 flex-wrap pt-1">
            {{-- Filter Status Verifikasi --}}
            <select
                wire:model.live="filterVerif"
                class="bg-white border border-slate-200 text-slate-700 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm font-medium"
            >
                <option value="">Semua Status</option>
                <option value="1">✓ Terverifikasi</option>
                <option value="0">⏳ Pending</option>
            </select>

            {{-- Filter Lokasi (Khusus Super Admin) --}}
            @if($isSuperAdmin && isset($lokasiList) && $lokasiList->isNotEmpty())
            <select
                wire:model.live="filterLokasi"
                class="bg-white border border-slate-200 text-slate-700 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm font-medium"
            >
                <option value="">🏢 Semua Lokasi</option>
                @foreach($lokasiList as $lok)
                    <option value="{{ $lok->id }}">{{ $lok->jenis_lokasi }}</option>
                @endforeach
            </select>
            @endif

            {{-- Reset Button --}}
            <button
                type="button"
                wire:click="resetFilter"
                class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-600 rounded-xl text-sm font-semibold transition shadow-sm cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                Reset Filter
            </button>

            {{-- Verifikasi Semua Kegiatan Pending (Khusus Admin) --}}
            @if($isAdmin && $totalPending > 0)
                <button
                    type="button"
                    wire:click="verifikasiSemua"
                    wire:confirm="Yakin ingin memverifikasi semua kegiatan pending sesuai filter saat ini?"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white rounded-xl text-sm font-bold transition shadow-md shadow-emerald-500/20 cursor-pointer disabled:opacity-50"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    Verifikasi Semua ({{ number_format($totalPending) }})
                </button>
            @endif

            {{-- Shortcut bulan ini / tahun ini untuk admin --}}
            @if($isAdmin)
                <button type="button"
                    wire:click="$set('filterTanggalDari', '{{ now()->startOfMonth()->format('Y-m-d') }}')"
                    wire:click.then="$set('filterTanggalSampai', '{{ now()->endOfMonth()->format('Y-m-d') }}')"
                    onclick="this.dispatchEvent(new CustomEvent('setmonth'))"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-white border border-slate-200 hover:border-teal-300 hover:bg-teal-50 text-slate-600 hover:text-teal-700 rounded-xl text-xs font-semibold transition shadow-sm cursor-pointer hidden"
                ></button>
            @endif
        </div>
    </div>

    {{-- Table --}}
    <div class="glass rounded-2xl border border-slate-200/80 overflow-hidden shadow-soft relative">

        {{-- Livewire Loading Indicator --}}
        <div wire:loading.flex class="absolute inset-0 bg-white/60 backdrop-blur-sm z-10 items-center justify-center rounded-2xl">
            <div class="flex flex-col items-center gap-3">
                <svg class="animate-spin h-8 w-8 text-teal-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-xs font-semibold text-slate-500">Memuat data kegiatan...</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-slate-700">
                <thead class="text-[11px] text-slate-500 uppercase tracking-wider bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="text-left py-3.5 px-5 font-bold">#</th>
                        <th class="text-left py-3.5 px-5 font-bold">Tanggal</th>
                        @if($isAdmin && !$effectiveUserId)
                            <th class="text-left py-3.5 px-5 font-bold">Pegawai</th>
                        @endif
                        <th class="text-left py-3.5 px-5 font-bold">Kegiatan</th>
                        <th class="text-left py-3.5 px-5 font-bold">Tempat</th>
                        <th class="text-left py-3.5 px-5 font-bold">Jam</th>
                        <th class="text-center py-3.5 px-5 font-bold">Foto</th>
                        <th class="text-left py-3.5 px-5 font-bold">Status</th>
                        @if($isAdmin)
                            <th class="text-left py-3.5 px-5 font-bold">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($kegiatan as $item)
                        <tr class="hover:bg-teal-50/40 transition-colors duration-150">
                            <td class="py-4 px-5 text-xs text-slate-400 font-medium">{{ $kegiatan->firstItem() + $loop->index }}</td>

                            {{-- Tanggal --}}
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="text-slate-800 font-bold text-sm">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</span>
                                <p class="text-xs text-slate-400 mt-0.5 font-medium">{{ \Carbon\Carbon::parse($item->awal_daftar)->format('H:i') }}</p>
                            </td>

                            {{-- Pegawai (hanya tampil jika admin melihat semua pegawai) --}}
                            @if($isAdmin && !$effectiveUserId)
                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-teal-400 to-emerald-400 text-white font-bold text-xs flex items-center justify-center flex-shrink-0 shadow-sm">
                                            {{ strtoupper(substr($item->nama ?? 'P', 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800 text-sm">{{ $item->nama }}</p>
                                            <p class="text-xs text-teal-600 font-medium font-mono">{{ $item->nip ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                            @endif

                            {{-- Kegiatan --}}
                            <td class="py-4 px-5 max-w-xs">
                                <span class="text-slate-700 text-sm font-medium leading-snug">{{ $item->kegiatan }}</span>
                            </td>

                            {{-- Tempat --}}
                            <td class="py-4 px-5">
                                @if($item->tempat)
                                    <span class="inline-flex items-center gap-1 text-slate-600 text-xs font-medium">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                        {{ $item->tempat }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-xs">-</span>
                                @endif
                            </td>

                            {{-- Jam --}}
                            <td class="py-4 px-5 whitespace-nowrap">
                                @if($item->jam_mulai && $item->jam_selesai)
                                    <span class="text-slate-600 text-xs font-semibold font-mono bg-slate-100 px-2 py-1 rounded-lg border border-slate-200">
                                        {{ substr($item->jam_mulai, 0, 5) }} – {{ substr($item->jam_selesai, 0, 5) }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-xs">-</span>
                                @endif
                            </td>

                            {{-- Foto Dokumentasi Kegiatan --}}
                            <td class="py-4 px-5 text-center">
                                @if(!empty($item->nama_disave))
                                    <div class="flex justify-center items-center">
                                        <a 
                                            href="{{ route('media.kegiatan', $item->nama_disave) }}" 
                                            target="_blank" 
                                            class="group relative inline-block cursor-pointer"
                                            title="Klik untuk melihat foto dokumentasi"
                                        >
                                            <img
                                                src="{{ route('media.kegiatan', $item->nama_disave) }}"
                                                alt="Dokumentasi"
                                                class="w-11 h-11 rounded-xl border-2 border-white object-cover shadow-sm group-hover:scale-125 transition-all duration-200"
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

                            {{-- Status --}}
                            <td class="py-4 px-5 whitespace-nowrap">
                                @if($item->verif == 1)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Terverifikasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Pending
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi (khusus Admin) --}}
                            @if($isAdmin)
                                <td class="py-4 px-5 whitespace-nowrap">
                                    @if($item->verif == 0)
                                        <button
                                            type="button"
                                            wire:click="verifikasi({{ $item->id }})"
                                            wire:loading.attr="disabled"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-600 hover:text-white border border-emerald-200 transition-all shadow-sm cursor-pointer"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                            Verifikasi
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            wire:click="batalVerifikasi({{ $item->id }})"
                                            wire:loading.attr="disabled"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-500 bg-slate-100 hover:bg-red-50 hover:text-red-600 border border-slate-200 hover:border-red-200 transition-all shadow-sm cursor-pointer"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            Batalkan
                                        </button>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ ($isAdmin && !$effectiveUserId) ? 9 : ($isAdmin ? 8 : 7) }}" class="py-16 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 mb-3 shadow-sm">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                    </div>
                                    <p class="font-bold text-slate-600">Tidak ada data kegiatan</p>
                                    <p class="text-xs text-slate-400 mt-1">Coba sesuaikan tanggal, filter verifikasi, atau kata kunci pencarian</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($kegiatan->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/60">
                {{ $kegiatan->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Konfirmasi & Pengisian Data Atasan untuk Export --}}
    <template x-teleport="body">
        <div
            x-show="showExportModal"
            x-cloak
            class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
            aria-labelledby="modal-title"
            role="dialog"
            aria-modal="true"
        >
            {{-- Backdrop --}}
            <div
                x-show="showExportModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
                @click="showExportModal = false"
                aria-hidden="true"
            ></div>

            {{-- Modal Box --}}
            <div
                x-show="showExportModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative z-10 bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all w-full max-w-lg max-h-[85dvh] sm:max-h-[90vh] flex flex-col border border-slate-100"
                @click.stop
            >
                {{-- Header with gradient --}}
                <div class="px-6 pt-5 pb-4 border-b border-slate-100 bg-gradient-to-r from-slate-50 via-white to-slate-50 flex items-center justify-between flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-2xl flex items-center justify-center text-white shadow-sm"
                            :class="exportType === 'pdf' ? 'bg-gradient-to-tr from-red-600 to-rose-500' : 'bg-gradient-to-tr from-blue-600 to-indigo-500'"
                        >
                            <template x-if="exportType === 'pdf'">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20M10.92,12.31C10.68,11.54 10.15,9.08 11.55,9.08C12.95,9.08 12.03,11.54 11.59,12.31C11.94,13.14 12.96,14.89 12.39,15.5C11.85,16.09 10.5,16.19 10.06,15.09C9.77,14.4 9.29,13.64 10.92,12.31M13.55,15.16C13.33,15.54 12.84,15.77 12.27,15.77H12.04C11.44,15.77 11.05,15.45 10.89,15.16L11.03,14.97C11.17,15.2 11.47,15.37 11.82,15.37C12.17,15.37 12.5,15.2 12.63,14.97L13.55,15.16Z"/></svg>
                            </template>
                            <template x-if="exportType === 'word'">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20M9.65,12.35L11.5,18.36L13,14.36L14.5,18.36L16.35,12.35H15.15L14.1,16.5L12.83,12.5H11.17L9.9,16.5L8.85,12.35H9.65Z"/></svg>
                            </template>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-800" id="modal-title">
                                Pengesahan & Tanda Tangan Atasan
                            </h3>
                            <p class="text-xs text-slate-500 font-medium">
                                Export Dokumen <span class="font-bold uppercase" :class="exportType === 'pdf' ? 'text-red-600' : 'text-blue-600'" x-text="exportType"></span> Laporan Kegiatan
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="showExportModal = false"
                        class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition-all cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                {{-- Form Body --}}
                <form @submit.prevent="doExport()" class="p-6 space-y-4 overflow-y-auto flex-1">
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs text-slate-600 flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-teal-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>
                            Masukkan data atasan langsung/pejabat penandatangan di bawah ini. Data ini akan dicetak pada kolom tanda tangan laporan.
                        </span>
                    </div>

                    {{-- Nama Jabatan Atasan --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Nama Jabatan Atasan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <input
                                type="text"
                                x-model="atasanJabatan"
                                placeholder="Contoh: Kepala Sub Bagian Kepegawaian dan Umum"
                                class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 focus:bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 rounded-xl text-xs font-medium text-slate-800 transition-all outline-none"
                                required
                            />
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Atau: <em>Kepala UPTD / Direktur RS / Kasubag TU</em></p>
                    </div>

                    {{-- Nama Lengkap dan Gelar Atasan --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Nama Lengkap & Gelar Atasan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <input
                                type="text"
                                x-model="atasanNama"
                                placeholder="Contoh: Dr. H. Ahmad Fauzi, M.Kes"
                                class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 focus:bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 rounded-xl text-xs font-medium text-slate-800 transition-all outline-none"
                                required
                            />
                        </div>
                    </div>

                    {{-- NIP Atasan --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            NIP Atasan <span class="text-slate-400 text-[10px] font-normal">(opsional)</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                            </div>
                            <input
                                type="text"
                                x-model="atasanNip"
                                placeholder="Contoh: 19800101 200501 1 001"
                                class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 focus:bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 rounded-xl text-xs font-mono font-medium text-slate-800 transition-all outline-none"
                            />
                        </div>
                    </div>

                    {{-- Toggle / Form Atasan Kedua (Mengetahui) --}}
                    <div class="pt-1">
                        <template x-if="!showAtasan2">
                            <button
                                type="button"
                                @click="showAtasan2 = true"
                                class="w-full py-2.5 px-4 rounded-xl border-2 border-dashed border-teal-200 hover:border-teal-400 bg-teal-50/40 hover:bg-teal-50 text-teal-700 text-xs font-bold flex items-center justify-center gap-2 transition-all cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Tambah Atasan Kedua (Mengetahui)
                            </button>
                        </template>

                        <template x-if="showAtasan2">
                            <div class="p-4 rounded-2xl bg-teal-50/50 border border-teal-200/80 space-y-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xs font-extrabold text-teal-800">Atasan Kedua (Mengetahui)</span>
                                        <p class="text-[10px] text-teal-600 font-medium">Akan dicetak dengan tulisan "Mengetahui," di atas tanda tangan</p>
                                    </div>
                                    <button
                                        type="button"
                                        @click="showAtasan2 = false; atasan2Jabatan = ''; atasan2Nama = ''; atasan2Nip = '';"
                                        class="text-[11px] font-bold text-red-500 hover:text-red-700 px-2 py-1 rounded-lg hover:bg-red-50 transition cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        Nama Jabatan Atasan Kedua <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        x-model="atasan2Jabatan"
                                        placeholder="Contoh: Kepala Dinas Kesehatan / Direktur RS / Kepala UPTD"
                                        class="w-full px-3.5 py-2 bg-white border border-slate-200 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 rounded-xl text-xs font-medium text-slate-800 transition-all outline-none"
                                        :required="showAtasan2"
                                    />
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        Nama Lengkap & Gelar Atasan Kedua <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        x-model="atasan2Nama"
                                        placeholder="Contoh: dr. R. Vini Adiani Dewi"
                                        class="w-full px-3.5 py-2 bg-white border border-slate-200 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 rounded-xl text-xs font-medium text-slate-800 transition-all outline-none"
                                        :required="showAtasan2"
                                    />
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        NIP Atasan Kedua <span class="text-slate-400 text-[10px] font-normal">(opsional)</span>
                                    </label>
                                    <input
                                        type="text"
                                        x-model="atasan2Nip"
                                        placeholder="Contoh: 19750101 200003 2 001"
                                        class="w-full px-3.5 py-2 bg-white border border-slate-200 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 rounded-xl text-xs font-mono font-medium text-slate-800 transition-all outline-none"
                                    />
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- LocalStorage hint --}}
                    <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1">
                        <span class="flex items-center gap-1 text-emerald-600 font-medium">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Tersimpan otomatis untuk export berikutnya
                        </span>
                        <button
                            type="button"
                            @click="atasanJabatan = ''; atasanNama = ''; atasanNip = ''; atasan2Jabatan = ''; atasan2Nama = ''; atasan2Nip = ''; showAtasan2 = false; localStorage.removeItem('haimob_atasan_jabatan'); localStorage.removeItem('haimob_atasan_nama'); localStorage.removeItem('haimob_atasan_nip'); localStorage.removeItem('haimob_atasan2_jabatan'); localStorage.removeItem('haimob_atasan2_nama'); localStorage.removeItem('haimob_atasan2_nip');"
                            class="text-slate-400 hover:text-red-500 underline cursor-pointer"
                        >
                            Reset Isian
                        </button>
                    </div>

                    {{-- Actions --}}
                    <div class="pt-4 flex items-center justify-end gap-2.5 border-t border-slate-100">
                        <button
                            type="button"
                            @click="showExportModal = false"
                            class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold transition-all cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 text-white rounded-xl text-xs font-bold transition-all shadow-md cursor-pointer hover:scale-[1.02]"
                            :class="exportType === 'pdf' ? 'bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 shadow-red-500/20' : 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 shadow-blue-500/20'"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            <span x-text="exportType === 'pdf' ? 'Download PDF' : 'Download Word'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

</div>
