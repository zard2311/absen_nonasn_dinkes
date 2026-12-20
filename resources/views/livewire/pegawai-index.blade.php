<div class="space-y-6">

    {{-- Page Header & Action --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Data Pegawai</h2>
                @if($isAdminUptd)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-teal-50 border border-teal-200 text-teal-800 text-xs font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                        {{ $userLokasiNama }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-purple-50 border border-purple-200 text-purple-800 text-xs font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                        Seluruh Jawa Barat (Super Admin)
                    </span>
                @endif
            </div>
            <p class="text-sm text-slate-500 mt-0.5 font-medium">
                {{ $isAdminUptd ? 'Kelola dan monitor data pegawai khusus di lingkungan ' . $userLokasiNama : 'Kelola dan kelompokkan data seluruh pegawai dinas dan faskes se-Jawa Barat' }}
            </p>
        </div>
        <button
            type="button"
            wire:click="create"
            class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-500 hover:to-teal-400 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-md shadow-teal-500/25 hover:scale-105 cursor-pointer"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Tambah Pegawai
        </button>
    </div>

    {{-- Flash Message --}}
    @if (session()->has('message'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl text-sm font-semibold shadow-sm">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('message') }}
        </div>
    @endif

    {{-- Filter & Pencarian Panel --}}
    <div class="glass p-5 rounded-2xl border border-slate-200/80 shadow-soft space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-teal-100/70 text-teal-700 flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-800">Filter &amp; Pencarian Data Pegawai</h3>
                    <p class="text-xs text-slate-400">Saring berdasarkan instansi kerja, ruangan/unit, status, dan profesi</p>
                </div>
            </div>

            <div class="flex items-center gap-2 self-start sm:self-auto">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-700 border border-teal-200">
                    <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                    <span>{{ number_format($totalFiltered) }} Pegawai Ditemukan</span>
                </span>

                @if($hasActiveFilter)
                    <button
                        type="button"
                        wire:click="resetFilter"
                        class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition cursor-pointer"
                        title="Hapus semua filter"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>Reset Filter</span>
                    </button>
                @endif
            </div>
        </div>

        {{-- Filter Inputs Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            {{-- Search Input --}}
            <div class="sm:col-span-2 lg:col-span-1">
                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Cari Pegawai</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input
                        wire:model.live.debounce.500ms="search"
                        type="text"
                        placeholder="NIP, NIK, nama, username..."
                        class="pl-9 w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 text-xs transition shadow-xs"
                    >
                </div>
            </div>

            {{-- Filter Lokasi Kerja --}}
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Lokasi / Instansi</label>
                @if($isAdminUptd)
                    <div class="w-full bg-slate-100 border border-slate-200 rounded-xl text-slate-700 py-2 px-3 text-xs font-semibold flex items-center justify-between">
                        <span class="truncate">{{ $userLokasiNama }}</span>
                        <span class="text-[10px] text-teal-700 font-bold bg-teal-100 px-1.5 py-0.5 rounded">Terkunci</span>
                    </div>
                @else
                    <select
                        wire:model.live="filterLokasi"
                        class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-xs shadow-xs transition"
                    >
                        <option value="">Semua Lokasi / RS</option>
                        @foreach($listLokasi as $lok)
                            <option value="{{ $lok->id }}">{{ $lok->jenis_lokasi }}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            {{-- Filter Unit Kerja --}}
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Unit Kerja / Ruangan</label>
                <select
                    wire:model.live="filterUnitKerja"
                    class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-xs shadow-xs transition"
                >
                    <option value="">Semua Unit Kerja</option>
                    @foreach($listUnitKerja as $uk)
                        <option value="{{ $uk->id }}">{{ $uk->jenis_unitkerja }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Jenis Pegawai --}}
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Jenis Pegawai</label>
                <select
                    wire:model.live="filterJenisPegawai"
                    class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-xs shadow-xs transition"
                >
                    <option value="">Semua Jenis Pegawai</option>
                    @foreach($listJenisPeg as $jp)
                        <option value="{{ $jp->id }}">{{ $jp->jenis_pegawai }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Status --}}
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Status Pegawai</label>
                <select
                    wire:model.live="filterStatus"
                    class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-xs shadow-xs transition"
                >
                    <option value="">Semua Status</option>
                    @foreach($listStatus as $st)
                        <option value="{{ $st->id }}">{{ $st->jenis_status }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Profesi --}}
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Profesi Nakes / Staf</label>
                <select
                    wire:model.live="filterProfesi"
                    class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-xs shadow-xs transition"
                >
                    <option value="">Semua Profesi</option>
                    @foreach($listProfesi as $pr)
                        <option value="{{ $pr->id }}">{{ $pr->jenis_profesi }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Level Akun --}}
            <div>
                <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Hak Akses / Role</label>
                <select
                    wire:model.live="filterLevel"
                    class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-xs shadow-xs transition"
                >
                    <option value="">Semua Role</option>
                    <option value="1">Super Administrator</option>
                    <option value="2">Admin UPTD / Rumah Sakit</option>
                    <option value="3">Pegawai Biasa</option>
                </select>
            </div>

            {{-- Quick Reset Button --}}
            <div class="flex items-end">
                <button
                    type="button"
                    wire:click="resetFilter"
                    class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition border border-slate-200 cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Bersihkan Filter</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="glass rounded-2xl border border-slate-200/80 overflow-hidden shadow-soft relative">
        <div wire:loading.flex wire:target="search, filterLokasi, filterUnitKerja, filterJenisPegawai, filterStatus, filterProfesi, filterLevel, resetFilter" class="absolute inset-0 bg-white/70 backdrop-blur-sm z-10 items-center justify-center rounded-2xl">
            <svg class="animate-spin h-7 w-7 text-teal-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-xs text-left text-slate-700">
                <thead class="text-[10px] uppercase bg-slate-50/80 text-slate-500 border-b border-slate-200 tracking-wider">
                    <tr>
                        <th class="px-3 py-2.5 font-bold whitespace-nowrap">#</th>
                        <th class="px-3 py-2.5 font-bold whitespace-nowrap">NIP / NIK</th>
                        <th class="px-3 py-2.5 font-bold whitespace-nowrap">Nama Pegawai</th>
                        <th class="px-3 py-2.5 font-bold whitespace-nowrap hidden md:table-cell">Jabatan / Unit</th>
                        <th class="px-3 py-2.5 font-bold whitespace-nowrap hidden lg:table-cell">Kontak</th>
                        <th class="px-3 py-2.5 font-bold whitespace-nowrap hidden lg:table-cell">Jenis Pegawai</th>
                        <th class="px-3 py-2.5 font-bold whitespace-nowrap">Status</th>
                        <th class="px-3 py-2.5 font-bold whitespace-nowrap text-right sticky right-0 bg-slate-50/80 z-10 border-l border-slate-200">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($pegawais as $p)
                        <tr class="hover:bg-teal-50/40 transition-colors duration-150">
                            <td class="px-3 py-2.5 text-[10px] text-slate-400 font-medium whitespace-nowrap">{{ $pegawais->firstItem() + $loop->index }}</td>
                            <td class="px-3 py-2.5 whitespace-nowrap">
                                @if($p->nip)
                                    <span class="font-mono text-[10px] font-semibold text-slate-600 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200 block whitespace-nowrap">NIP: {{ $p->nip }}</span>
                                @endif
                                @if($p->nik)
                                    <span class="font-mono text-[10px] text-slate-400 mt-0.5 block whitespace-nowrap">NIK: {{ $p->nik }}</span>
                                @endif
                                @if(!$p->nip && !$p->nik)
                                    <span class="text-slate-400 text-[10px]">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-tr from-teal-400 to-emerald-500 text-white font-bold text-[10px] flex items-center justify-center flex-shrink-0 shadow-sm">
                                        {{ strtoupper(substr($p->nama ?? 'P', 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-800 truncate max-w-[180px]">{{ $p->nama }}</p>
                                        @if($p->email)
                                            <p class="text-[10px] text-slate-400 font-medium truncate max-w-[180px]">{{ $p->email }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-2.5 whitespace-nowrap hidden md:table-cell">
                                <p class="text-slate-800 text-xs font-bold truncate max-w-[160px]">{{ $p->jabatan ?? '-' }}</p>
                                @php
                                    $unitKerja = $listUnitKerja->firstWhere('id', $p->ruangan);
                                    $lokasiPeg = $listLokasi->firstWhere('id', $p->id_lokasi);
                                @endphp
                                @if($unitKerja)
                                    <p class="text-[10px] text-teal-600 font-semibold mt-0.5 truncate max-w-[160px]">{{ $unitKerja->jenis_unitkerja }}</p>
                                @endif
                                @if($lokasiPeg)
                                    <span class="inline-flex items-center gap-1 text-[9px] text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded mt-0.5 border border-slate-200 whitespace-nowrap">
                                        <svg class="w-2.5 h-2.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                        <span class="truncate max-w-[120px]">{{ $lokasiPeg->jenis_lokasi }}</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 whitespace-nowrap hidden lg:table-cell">
                                @if($p->hp)
                                    <span class="text-[10px] text-slate-600 flex items-center gap-1 whitespace-nowrap">
                                        <svg class="w-2.5 h-2.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        {{ $p->hp }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[10px]">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 whitespace-nowrap hidden lg:table-cell">
                                @php
                                    $jenisPeg = $listJenisPeg->firstWhere('id', $p->spegawai);
                                @endphp
                                @if($jenisPeg)
                                    @php
                                        $colors = [
                                            'PNS' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'CPNS' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'BLUD/P3K' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        ];
                                        $color = $colors[$jenisPeg->jenis_pegawai] ?? 'bg-amber-50 text-amber-700 border-amber-200';
                                    @endphp
                                    <span class="inline-flex items-center gap-1 {{ $color }} px-2 py-0.5 rounded-full text-[10px] font-bold border whitespace-nowrap flex-shrink-0">
                                        {{ $jenisPeg->jenis_pegawai }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[10px]">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 whitespace-nowrap">
                                @php
                                    $st = $listStatus->firstWhere('id', $p->status);
                                @endphp
                                @if($st)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold border whitespace-nowrap flex-shrink-0 {{ $p->status == 1 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $p->status == 1 ? 'bg-emerald-500' : 'bg-red-500' }} flex-shrink-0"></span>
                                        {{ $st->jenis_status }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[10px]">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 text-right whitespace-nowrap sticky right-0 bg-white z-10 border-l border-slate-100">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button
                                        type="button"
                                        wire:click="edit({{ $p->id }})"
                                        class="p-1.5 text-teal-700 bg-teal-50 hover:bg-teal-600 hover:text-white border border-teal-200/80 hover:border-teal-600 rounded-lg transition-all shadow-sm cursor-pointer flex-shrink-0"
                                        title="Edit"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="delete({{ $p->id }})"
                                        wire:confirm="Apakah Anda yakin ingin menghapus data pegawai ini?"
                                        class="p-1.5 text-red-600 bg-red-50 hover:bg-red-600 hover:text-white border border-red-200/80 hover:border-red-600 rounded-lg transition-all shadow-sm cursor-pointer flex-shrink-0"
                                        title="Hapus"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-16 text-center bg-slate-50/60">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    </div>
                                    <p class="font-bold text-slate-600">Tidak ada data pegawai ditemukan</p>
                                    <p class="text-sm text-slate-400">Coba ubah kata kunci pencarian</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-xs text-slate-500 font-medium">
                Total: <span class="font-bold text-slate-700">{{ number_format($pegawais->total()) }}</span> pegawai
                @if($pegawais->hasPages())
                    &bull; Menampilkan <span class="font-bold text-slate-700">{{ $pegawais->firstItem() }}–{{ $pegawais->lastItem() }}</span>
                @endif
            </p>
            {{ $pegawais->links() }}
        </div>
    </div>

    {{-- ===== MODAL FORM ===== --}}
    @if($isOpen)
        @teleport('body')
        <div class="fixed inset-0 z-[60] overflow-y-auto" role="dialog" aria-modal="true" x-data="{}" x-init="$el.focus()">
            {{-- Backdrop --}}
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[50] transition-opacity" wire:click="closeModal"></div>

            <div class="fixed inset-0 z-[55] flex items-center justify-center px-3 py-4">
                {{-- Panel --}}
                <div class="relative w-full max-w-6xl bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200/80">

                    {{-- Header --}}
                    <div class="px-5 py-4 bg-gradient-to-r from-teal-700 to-teal-500 flex items-center justify-between sticky top-0 z-10">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-extrabold text-white tracking-tight truncate min-w-0">
                                {{ $pegawai_id ? 'Edit Data Pegawai' : 'Tambah Pegawai Baru' }}
                            </h3>
                        </div>
                        <button type="button" wire:click="closeModal" class="text-white/70 hover:text-white p-1.5 rounded-lg hover:bg-white/20 transition cursor-pointer flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="store" class="flex flex-col h-[85vh] max-h-[85vh]">
                        <div class="overflow-y-auto flex-1 divide-y divide-slate-100 pr-1">

                            {{-- ── SECTION 1: Identitas ── --}}
                            <div class="px-5 py-4">
                                <h4 class="text-xs font-extrabold text-teal-700 uppercase tracking-wider flex items-center gap-2 mb-3">
                                    <span class="w-5 h-5 rounded bg-teal-100 flex items-center justify-center text-teal-700 font-black text-[10px]">1</span>
                                    Identitas Pegawai
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    {{-- Nama --}}
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                                        <input type="text" wire:model="nama" placeholder="Nama dengan gelar"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                        @error('nama') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                                    </div>
                                    {{-- NIP --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">NIP</label>
                                        <input type="text" wire:model="nip" placeholder="Nomor Induk Pegawai"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                        @error('nip') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                                    </div>
                                    {{-- NIK --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">NIK (KTP)</label>
                                        <input type="text" wire:model="nik" placeholder="Nomor Induk Kependudukan"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                    {{-- No Karpeg --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">No. Karpeg</label>
                                        <input type="text" wire:model="no_karpeg" placeholder="Nomor Kartu Pegawai"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                    {{-- Jenis Kelamin --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Kelamin</label>
                                        <select wire:model="jenis_kelamin" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                            <option value="">-- Pilih --</option>
                                            <option value="1">Laki-laki</option>
                                            <option value="2">Perempuan</option>
                                        </select>
                                    </div>
                                    {{-- Agama --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Agama</label>
                                        <select wire:model="jenis_agama" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                            <option value="">-- Pilih --</option>
                                            @foreach($listAgama as $ag)
                                                <option value="{{ $ag->id }}">{{ $ag->jenis_agama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    {{-- Tempat Lahir --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tempat Lahir</label>
                                        <input type="text" wire:model="tempat_lahir" placeholder="Kota/kabupaten"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                    {{-- Tanggal Lahir --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Lahir</label>
                                        <input type="date" wire:model="tgl_lahir"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                </div>
                            </div>

                            {{-- ── SECTION 2: Kepegawaian ── --}}
                            <div class="px-5 py-4">
                                <h4 class="text-xs font-extrabold text-teal-700 uppercase tracking-wider flex items-center gap-2 mb-4">
                                    <span class="w-5 h-5 rounded bg-teal-100 flex items-center justify-center text-teal-700 font-black text-[10px]">2</span>
                                    Data Kepegawaian
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    {{-- Jenis Pegawai (spegawai) --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Pegawai</label>
                                        <select wire:model="spegawai" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                            <option value="">-- Pilih --</option>
                                            @foreach($listJenisPeg as $jp)
                                                <option value="{{ $jp->id }}">{{ $jp->jenis_pegawai }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    {{-- Status --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Pegawai</label>
                                        <select wire:model="status" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                            <option value="">-- Pilih --</option>
                                            @foreach($listStatus as $st)
                                                <option value="{{ $st->id }}">{{ $st->jenis_status }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    {{-- Profesi --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Profesi / Jabatan Fungsional</label>
                                        <select wire:model="profesi" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                            <option value="">-- Pilih --</option>
                                            @foreach($listProfesi as $pr)
                                                <option value="{{ $pr->id }}">{{ $pr->jenis_profesi }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    {{-- Jabatan --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jabatan / Pangkat</label>
                                        <input type="text" wire:model="jabatan" placeholder="Contoh: Penata Muda Tk.I"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                    {{-- Unit Kerja (ruangan) --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Unit Kerja / Ruangan</label>
                                        <select wire:model="ruangan" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                            <option value="">-- Pilih Unit Kerja --</option>
                                            @foreach($listUnitKerja as $uk)
                                                <option value="{{ $uk->id }}">{{ $uk->jenis_unitkerja }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    {{-- Instansi/Lokasi --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Instansi / Lokasi Kerja</label>
                                        @if($isAdminUptd)
                                            <div class="w-full bg-slate-100 border border-slate-200 rounded-xl text-slate-700 py-2 px-3 text-sm font-semibold flex items-center justify-between">
                                                <span>{{ $userLokasiNama }}</span>
                                                <span class="text-xs text-teal-700 font-bold bg-teal-100 px-2 py-0.5 rounded">Lokasi Anda</span>
                                            </div>
                                        @else
                                            <select wire:model="id_lokasi" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                                <option value="">-- Pilih Instansi --</option>
                                                @foreach($listLokasi as $lok)
                                                    <option value="{{ $lok->id }}">{{ $lok->jenis_lokasi }}</option>
                                                @endforeach
                                            </select>
                                        @endif
                                    </div>
                                    {{-- Jam Kerja --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Kerja / Shift</label>
                                        <select wire:model="id_jam_kerja" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                            <option value="">-- Pilih Jam Kerja --</option>
                                            @foreach($listJamKerja as $jk)
                                                <option value="{{ $jk->id }}">{{ $jk->jam_kerja }} ({{ substr($jk->masuk,0,5) }}–{{ substr($jk->keluar,0,5) }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    {{-- Level --}}
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Level Akses</label>
                                        <select wire:model="level" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                            <option value="">-- Pilih Level --</option>
                                            @if($isSuperAdmin)
                                                <option value="1">1 – Super Administrator (Seluruh Jabar)</option>
                                            @endif
                                            <option value="2">2 – Admin UPTD / Rumah Sakit</option>
                                            <option value="3">3 – Pegawai Biasa</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- ── SECTION 3: Kontak & Alamat ── --}}
                            <div class="px-5 py-4">
                                <h4 class="text-xs font-extrabold text-teal-700 uppercase tracking-wider flex items-center gap-2 mb-4">
                                    <span class="w-5 h-5 rounded bg-teal-100 flex items-center justify-center text-teal-700 font-black text-[10px]">3</span>
                                    Kontak & Alamat
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">No. HP / WhatsApp</label>
                                        <input type="text" wire:model="hp" placeholder="08xx..."
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                                        <input type="email" wire:model="email" placeholder="nama@email.com"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap</label>
                                        <input type="text" wire:model="alamat" placeholder="Jl. Contoh No. 1"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                    <div class="grid grid-cols-4 gap-2 md:col-span-2">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-1.5">RT</label>
                                            <input type="text" wire:model="rt" placeholder="001"
                                                class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3 text-sm shadow-sm transition">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-1.5">RW</label>
                                            <input type="text" wire:model="rw" placeholder="002"
                                                class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3 text-sm shadow-sm transition">
                                        </div>
                                        <div class="col-span-2">
                                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Desa / Kelurahan</label>
                                            <input type="text" wire:model="desa"
                                                class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3 text-sm shadow-sm transition">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kecamatan</label>
                                        <input type="text" wire:model="kecamatan"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kota / Kabupaten</label>
                                        <input type="text" wire:model="kota"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Provinsi</label>
                                        <input type="text" wire:model="provinsi"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                </div>
                            </div>

                            {{-- ── SECTION 4: Administrasi ── --}}
                            <div class="px-5 py-4">
                                <h4 class="text-xs font-extrabold text-teal-700 uppercase tracking-wider flex items-center gap-2 mb-4">
                                    <span class="w-5 h-5 rounded bg-teal-100 flex items-center justify-center text-teal-700 font-black text-[10px]">4</span>
                                    Administrasi & Jaminan
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">NPWP</label>
                                        <input type="text" wire:model="npwp" placeholder="XX.XXX.XXX.X-XXX.XXX"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">BPJS Ketenagakerjaan</label>
                                        <input type="text" wire:model="bpjs_ketenagakerjaan" placeholder="No. BPJS TK"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">BPJS Kesehatan</label>
                                        <input type="text" wire:model="bpjs_kesehatan" placeholder="No. BPJS Kes"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                </div>
                            </div>

                            {{-- ── SECTION 5: Akun Login ── --}}
                            <div class="px-5 py-4">
                                <h4 class="text-xs font-extrabold text-teal-700 uppercase tracking-wider flex items-center gap-2 mb-4">
                                    <span class="w-5 h-5 rounded bg-teal-100 flex items-center justify-center text-teal-700 font-black text-[10px]">5</span>
                                    Akun Login Aplikasi
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Username <span class="text-red-500">*</span></label>
                                        <input type="text" wire:model="username" placeholder="Username unik"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                        @error('username') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                                    </div>
                                    <div x-data="{ show: false }">
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                            Password {!! $pegawai_id ? '<span class="font-normal text-slate-400">(Kosongkan jika tidak diubah)</span>' : '<span class="text-red-500">*</span>' !!}
                                        </label>
                                        <div class="relative">
                                            <input :type="show ? 'text' : 'password'" wire:model="passwd"
                                                placeholder="{{ $pegawai_id ? 'Isi untuk mengubah password' : 'Min. 12 karakter (A-Z, a-z, 0-9, simbol)' }}"
                                                class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 pl-3.5 pr-11 text-sm shadow-sm transition">
                                            <button
                                                type="button"
                                                @click="show = !show"
                                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-teal-600 transition cursor-pointer"
                                                :title="show ? 'Sembunyikan password' : 'Lihat password'"
                                            >
                                                <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                            </button>
                                        </div>
                                        @error('passwd') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                                        <p class="text-[11px] text-slate-400 mt-1">Minimal 12 karakter: 1 huruf kapital, 1 nonkapital, 1 angka &amp; 1 karakter spesial.</p>
                                    </div>
                                </div>
                            </div>

                        </div>{{-- end scroll area --}}

                        {{-- Footer --}}
                        <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/60 flex justify-end gap-2 sticky bottom-0 z-10 shrink-0">
                            <button type="button" wire:click="closeModal"
                                class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition shadow-sm">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-5 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-500 hover:to-teal-400 rounded-xl transition shadow-md shadow-teal-500/25 hover:scale-105">
                                {{ $pegawai_id ? 'Simpan Perubahan' : 'Tambah Pegawai' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endteleport
    @endif

</div>
