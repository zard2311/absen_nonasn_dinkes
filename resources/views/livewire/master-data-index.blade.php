<div class="space-y-6">

    {{-- Page Header & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Master Data Sistem</h2>
            <p class="text-sm text-slate-500 mt-0.5 font-medium">Kelola referensi data lokasi kerja, jam kerja, unit kerja, jabatan, dan profesi</p>
        </div>
        <button
            type="button"
            wire:click="create"
            class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-500 hover:to-teal-400 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-md shadow-teal-500/25 hover:scale-105 cursor-pointer"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            @if($tab === 'lokasi') Tambah Lokasi
            @elseif($tab === 'jam_kerja') Tambah Jam Kerja
            @elseif($tab === 'unit_kerja') Tambah Unit Kerja
            @elseif($tab === 'jabatan') Tambah Jabatan
            @elseif($tab === 'profesi') Tambah Profesi
            @elseif($tab === 'jenis_pegawai') Tambah Jenis Pegawai
            @endif
        </button>
    </div>

    {{-- Flash Message --}}
    @if (session()->has('message'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl text-sm font-semibold shadow-sm">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('message') }}
        </div>
    @endif

    {{-- Tabs Navigation Bar --}}
    <div class="glass p-2 rounded-2xl border border-slate-200/80 shadow-soft overflow-x-auto">
        <div class="flex items-center gap-1.5 min-w-max">
            {{-- Tab 1: Lokasi --}}
            <button
                type="button"
                wire:click="setTab('lokasi')"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $tab === 'lokasi' ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:bg-slate-100/80 hover:text-teal-700' }}"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Lokasi Kerja</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $tab === 'lokasi' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $counts['lokasi'] }}</span>
            </button>

            {{-- Tab 2: Jam Kerja --}}
            <button
                type="button"
                wire:click="setTab('jam_kerja')"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $tab === 'jam_kerja' ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:bg-slate-100/80 hover:text-teal-700' }}"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Jam Kerja & Shift</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $tab === 'jam_kerja' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $counts['jam_kerja'] }}</span>
            </button>

            {{-- Tab 3: Unit Kerja --}}
            <button
                type="button"
                wire:click="setTab('unit_kerja')"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $tab === 'unit_kerja' ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:bg-slate-100/80 hover:text-teal-700' }}"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                <span>Unit Kerja / Ruangan</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $tab === 'unit_kerja' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $counts['unit_kerja'] }}</span>
            </button>

            {{-- Tab 4: Jabatan --}}
            <button
                type="button"
                wire:click="setTab('jabatan')"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $tab === 'jabatan' ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:bg-slate-100/80 hover:text-teal-700' }}"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span>Jenis Jabatan</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $tab === 'jabatan' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $counts['jabatan'] }}</span>
            </button>

            {{-- Tab 5: Profesi --}}
            <button
                type="button"
                wire:click="setTab('profesi')"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $tab === 'profesi' ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:bg-slate-100/80 hover:text-teal-700' }}"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Jenis Profesi</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $tab === 'profesi' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $counts['profesi'] }}</span>
            </button>

            {{-- Tab 6: Jenis Pegawai --}}
            <button
                type="button"
                wire:click="setTab('jenis_pegawai')"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $tab === 'jenis_pegawai' ? 'bg-gradient-to-r from-teal-600 to-teal-500 text-white shadow-md shadow-teal-500/25' : 'text-slate-600 hover:bg-slate-100/80 hover:text-teal-700' }}"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span>Jenis Pegawai</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $tab === 'jenis_pegawai' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $counts['jenis_pegawai'] }}</span>
            </button>
        </div>
    </div>

    {{-- Search Filter --}}
    <div class="glass p-4 rounded-2xl border border-slate-200/80 shadow-soft">
        <div class="relative max-w-md">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input
                wire:model.live.debounce.300ms="search"
                type="text"
                placeholder="Cari data master..."
                class="pl-10 w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 text-sm transition shadow-sm"
            >
        </div>
    </div>

    {{-- Data Table --}}
    <div class="glass rounded-2xl border border-slate-200/80 overflow-hidden shadow-soft relative">
        <div wire:loading.flex wire:target="search,setTab" class="absolute inset-0 bg-white/70 backdrop-blur-sm z-10 items-center justify-center rounded-2xl">
            <svg class="animate-spin h-7 w-7 text-teal-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-700">
                <thead class="text-[11px] uppercase bg-slate-50/80 text-slate-500 border-b border-slate-200 tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">#</th>

                        @if($tab === 'lokasi')
                            <th class="px-5 py-3.5 font-bold">Nama Lokasi Kerja</th>
                            <th class="px-5 py-3.5 font-bold">Batas Latitude (Lat1 - Lat2)</th>
                            <th class="px-5 py-3.5 font-bold">Batas Longitude (Long1 - Long2)</th>
                            <th class="px-5 py-3.5 font-bold text-center">Peta Lokasi</th>
                        @elseif($tab === 'jam_kerja')
                            <th class="px-5 py-3.5 font-bold">Nama Jam Kerja</th>
                            <th class="px-5 py-3.5 font-bold">Waktu (Masuk - Keluar)</th>
                            <th class="px-5 py-3.5 font-bold">Shift</th>
                            <th class="px-5 py-3.5 font-bold">Lokasi Kerja</th>
                            <th class="px-5 py-3.5 font-bold">Hari / Menit</th>
                        @elseif($tab === 'unit_kerja')
                            <th class="px-5 py-3.5 font-bold">Nama Unit Kerja / Ruangan</th>
                        @elseif($tab === 'jabatan')
                            <th class="px-5 py-3.5 font-bold">Nama Jenis Jabatan</th>
                        @elseif($tab === 'profesi')
                            <th class="px-5 py-3.5 font-bold">Nama Jenis Profesi</th>
                        @elseif($tab === 'jenis_pegawai')
                            <th class="px-5 py-3.5 font-bold">ID</th>
                            <th class="px-5 py-3.5 font-bold">Nama Jenis Pegawai</th>
                        @endif

                        <th class="px-5 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($items as $item)
                        <tr class="hover:bg-teal-50/40 transition-colors duration-150">
                            <td class="px-5 py-4 text-xs text-slate-400 font-medium">{{ $items->firstItem() + $loop->index }}</td>

                            {{-- CONTENT PER TAB --}}
                            @if($tab === 'lokasi')
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-xs flex-shrink-0">
                                            🏢
                                        </div>
                                        <p class="font-bold text-slate-800 text-sm">{{ $item->jenis_lokasi }}</p>
                                    </div>
                                </td>
                                <td class="px-5 py-4 font-mono text-xs text-slate-600">
                                    {{ $item->lat1 ?? '-' }} s/d {{ $item->lat2 ?? '-' }}
                                </td>
                                <td class="px-5 py-4 font-mono text-xs text-slate-600">
                                    {{ $item->long1 ?? '-' }} s/d {{ $item->long2 ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if($item->lat1 && $item->long1)
                                        <a href="https://maps.google.com/?q={{ $item->lat1 }},{{ $item->long1 }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold text-teal-700 bg-teal-50 border border-teal-200 rounded-lg hover:bg-teal-600 hover:text-white transition shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            Titik Peta
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400 italic">-</span>
                                    @endif
                                </td>

                            @elseif($tab === 'jam_kerja')
                                <td class="px-5 py-4 font-bold text-slate-800 text-sm">
                                    {{ $item->jam_kerja }}
                                    @if($item->lintas_hari)
                                        <span class="ml-1.5 px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Lintas Hari</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <span class="font-mono text-xs font-bold text-teal-700 bg-teal-50 px-2.5 py-1 rounded-lg border border-teal-200">
                                        {{ substr($item->masuk, 0, 5) }} – {{ substr($item->keluar, 0, 5) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">
                                        Shift {{ $item->shift ?? '1' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-xs font-medium text-slate-700">
                                    {{ $item->nama_lokasi ?? 'Semua / Umum' }}
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500">
                                    {{ $item->jml_hk ?? '5' }} Hari &bull; {{ $item->jml_menit ?? '450' }} Menit
                                </td>

                            @elseif($tab === 'unit_kerja')
                                <td class="px-5 py-4 font-bold text-slate-800 text-sm">
                                    {{ $item->jenis_unitkerja }}
                                </td>

                            @elseif($tab === 'jabatan')
                                <td class="px-5 py-4 font-bold text-slate-800 text-sm">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $item->jenis_jabatan }}
                                    </span>
                                </td>

                            @elseif($tab === 'profesi')
                                <td class="px-5 py-4 font-bold text-slate-800 text-sm">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full bg-teal-500"></div>
                                        <span>{{ $item->jenis_profesi }}</span>
                                    </div>
                                </td>

                            @elseif($tab === 'jenis_pegawai')
                                <td class="px-5 py-4 font-mono text-xs text-slate-400 font-bold">
                                    #{{ $item->id }}
                                </td>
                                <td class="px-5 py-4 font-bold text-slate-800 text-sm">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        {{ $item->jenis_pegawai }}
                                    </span>
                                </td>
                            @endif

                            {{-- ACTIONS --}}
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        wire:click="edit({{ $item->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-teal-700 bg-teal-50 hover:bg-teal-600 hover:text-white border border-teal-200/80 hover:border-teal-600 rounded-lg transition-all shadow-sm cursor-pointer"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="delete({{ $item->id }})"
                                        wire:confirm="Apakah Anda yakin ingin menghapus data ini?"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-red-600 bg-red-50 hover:bg-red-600 hover:text-white border border-red-200/80 hover:border-red-600 rounded-lg transition-all shadow-sm cursor-pointer"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-16 text-center bg-slate-50/60">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    </div>
                                    <p class="font-bold text-slate-600">Tidak ada data master ditemukan</p>
                                    <p class="text-sm text-slate-400">Silakan tambahkan data baru atau ubah pencarian</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-xs text-slate-500 font-medium">
                Total: <span class="font-bold text-slate-700">{{ number_format($items->total()) }}</span> data
                @if($items->hasPages())
                    &bull; Menampilkan <span class="font-bold text-slate-700">{{ $items->firstItem() }}–{{ $items->lastItem() }}</span>
                @endif
            </p>
            {{ $items->links() }}
        </div>
    </div>

    {{-- ===== MODAL FORM ===== --}}
    @if($isOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            {{-- Backdrop --}}
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 transition-opacity" wire:click="closeModal"></div>

            <div class="flex items-start justify-center min-h-screen px-4 pt-10 pb-20 relative z-50">
                {{-- Panel --}}
                <div class="relative w-full max-w-xl bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-200/80 my-6">

                    {{-- Header --}}
                    <div class="px-7 py-5 bg-gradient-to-r from-teal-700 to-teal-500 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <h3 class="text-lg font-extrabold text-white tracking-tight">
                                {{ $editId ? 'Edit Master Data' : 'Tambah Master Data' }}
                                (@if($tab === 'lokasi') Lokasi Kerja
                                 @elseif($tab === 'jam_kerja') Jam Kerja
                                 @elseif($tab === 'unit_kerja') Unit Kerja
                                 @elseif($tab === 'jabatan') Jenis Jabatan
                                 @elseif($tab === 'profesi') Jenis Profesi
                                 @elseif($tab === 'jenis_pegawai') Jenis Pegawai
                                 @endif)
                            </h3>
                        </div>
                        <button type="button" wire:click="closeModal" class="text-white/70 hover:text-white p-1.5 rounded-lg hover:bg-white/20 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="store">
                        <div class="p-7 space-y-4 max-h-[70vh] overflow-y-auto">

                            {{-- 1. FORM LOKASI --}}
                            @if($tab === 'lokasi')
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lokasi Kerja / Faskes <span class="text-red-500">*</span></label>
                                    <input type="text" wire:model="jenis_lokasi" placeholder="Contoh: Puskesmas Soreang, RSUD..."
                                        class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3.5 text-sm shadow-sm transition">
                                    @error('jenis_lokasi') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                                </div>

                                <div class="p-3.5 bg-teal-50/70 border border-teal-200/60 rounded-2xl text-xs text-teal-800 space-y-1">
                                    <p class="font-bold flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Koordinat Geofencing Bounding Box GPS:
                                    </p>
                                    <p class="text-[11px] text-teal-700 leading-relaxed">Sistem mendeteksi kehadiran jika koordinat pegawai berada di antara Batas 1 dan Batas 2.</p>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Latitude 1 (Batas Atas)</label>
                                        <input type="text" wire:model="lat1" placeholder="-6.90000"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                        @error('lat1') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Latitude 2 (Batas Bawah)</label>
                                        <input type="text" wire:model="lat2" placeholder="-6.90200"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                        @error('lat2') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Longitude 1 (Batas Kiri)</label>
                                        <input type="text" wire:model="long1" placeholder="107.59900"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                        @error('long1') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Longitude 2 (Batas Kanan)</label>
                                        <input type="text" wire:model="long2" placeholder="107.60200"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                        @error('long2') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                            {{-- 2. FORM JAM KERJA --}}
                            @elseif($tab === 'jam_kerja')
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Jam Kerja / Shift <span class="text-red-500">*</span></label>
                                    <input type="text" wire:model="jam_kerja" placeholder="Contoh: Normal, Shift 1 (Pagi)"
                                        class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3.5 text-sm shadow-sm transition">
                                    @error('jam_kerja') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Masuk <span class="text-red-500">*</span></label>
                                        <input type="time" wire:model="masuk"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3.5 text-sm shadow-sm transition">
                                        @error('masuk') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Keluar / Pulang <span class="text-red-500">*</span></label>
                                        <input type="time" wire:model="keluar"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3.5 text-sm shadow-sm transition">
                                        @error('keluar') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Shift Ke</label>
                                        <select wire:model="shift" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3.5 text-sm shadow-sm transition">
                                            <option value="1">Shift 1 (Pagi / Reguler)</option>
                                            <option value="2">Shift 2 (Siang)</option>
                                            <option value="3">Shift 3 (Malam)</option>
                                            <option value="4">Shift 4</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi Khusus</label>
                                        <select wire:model="id_lokasi" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3.5 text-sm shadow-sm transition">
                                            <option value="0">-- Berlaku Umum / Semua Lokasi --</option>
                                            @foreach($listLokasiOptions as $opt)
                                                <option value="{{ $opt->id }}">{{ $opt->jenis_lokasi }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Lintas Hari</label>
                                        <select wire:model="lintas_hari" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                            <option value="0">Tidak</option>
                                            <option value="1">Ya (Malam-Pagi)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jml Hari Kerja</label>
                                        <input type="number" wire:model="jml_hk" min="1" max="7"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jml Menit Kerja</label>
                                        <input type="number" wire:model="jml_menit"
                                            class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2 px-3 text-sm shadow-sm transition">
                                    </div>
                                </div>

                            {{-- 3. FORM UNIT KERJA --}}
                            @elseif($tab === 'unit_kerja')
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Unit Kerja / Ruangan <span class="text-red-500">*</span></label>
                                    <input type="text" wire:model="jenis_unitkerja" placeholder="Contoh: Instalasi Rawat Inap, Bagian Keuangan"
                                        class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3.5 text-sm shadow-sm transition">
                                    @error('jenis_unitkerja') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                                </div>

                            {{-- 4. FORM JABATAN --}}
                            @elseif($tab === 'jabatan')
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Jenis Jabatan <span class="text-red-500">*</span></label>
                                    <input type="text" wire:model="jenis_jabatan" placeholder="Contoh: Struktural, Fungsional, Pelaksana"
                                        class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3.5 text-sm shadow-sm transition">
                                    @error('jenis_jabatan') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                                </div>

                            {{-- 5. FORM PROFESI --}}
                            @elseif($tab === 'profesi')
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Jenis Profesi <span class="text-red-500">*</span></label>
                                    <input type="text" wire:model="jenis_profesi" placeholder="Contoh: Dokter Umum, Perawat, Pranata Komputer"
                                        class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3.5 text-sm shadow-sm transition">
                                    @error('jenis_profesi') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                                </div>

                            {{-- 6. FORM JENIS PEGAWAI --}}
                            @elseif($tab === 'jenis_pegawai')
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Jenis Pegawai / Status <span class="text-red-500">*</span></label>
                                    <input type="text" wire:model="jenis_pegawai" placeholder="Contoh: PNS, PPPK, Honorer, Outsourcing"
                                        class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500 py-2.5 px-3.5 text-sm shadow-sm transition">
                                    @error('jenis_pegawai') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
                                </div>
                            @endif

                        </div>

                        {{-- Footer --}}
                        <div class="px-7 py-4 border-t border-slate-100 bg-slate-50/60 flex justify-end gap-3">
                            <button type="button" wire:click="closeModal"
                                class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition shadow-sm cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-5 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-500 hover:to-teal-400 rounded-xl transition shadow-md shadow-teal-500/25 hover:scale-105 cursor-pointer">
                                {{ $editId ? 'Simpan Perubahan' : 'Tambah Data' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

</div>

