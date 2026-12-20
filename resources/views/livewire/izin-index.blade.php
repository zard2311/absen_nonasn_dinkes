<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Manajemen Izin & Cuti</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                @if($isAdminUptd)
                    <span class="inline-flex items-center gap-1 font-bold text-teal-700">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $userLokasiNama }}
                    </span> ·
                @endif
                Proses dan setujui pengajuan izin atau cuti pegawai
            </p>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm font-semibold flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="glass p-4 rounded-2xl border border-yellow-200/80 shadow-soft text-center cursor-pointer hover:border-yellow-400 transition" wire:click="$set('filterStatus','pending')">
            <p class="text-2xl font-extrabold text-yellow-600">{{ $stats['pending'] }}</p>
            <p class="text-xs font-bold text-slate-500 mt-1">⏳ Menunggu</p>
        </div>
        <div class="glass p-4 rounded-2xl border border-green-200/80 shadow-soft text-center cursor-pointer hover:border-green-400 transition" wire:click="$set('filterStatus','disetujui')">
            <p class="text-2xl font-extrabold text-green-600">{{ $stats['disetujui'] }}</p>
            <p class="text-xs font-bold text-slate-500 mt-1">✅ Disetujui</p>
        </div>
        <div class="glass p-4 rounded-2xl border border-red-200/80 shadow-soft text-center cursor-pointer hover:border-red-400 transition" wire:click="$set('filterStatus','ditolak')">
            <p class="text-2xl font-extrabold text-red-500">{{ $stats['ditolak'] }}</p>
            <p class="text-xs font-bold text-slate-500 mt-1">❌ Ditolak</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="glass p-4 rounded-2xl border border-slate-200/80 shadow-soft flex flex-wrap gap-3 items-end">
        {{-- Cari nama --}}
        <div class="flex-1 min-w-[180px]">
            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Cari Pegawai</label>
            <input type="text" wire:model.live.debounce.300ms="filterCari" placeholder="Nama / NIP..."
                class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm bg-white">
        </div>
        {{-- Kategori --}}
        <div class="min-w-[150px]">
            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Kategori</label>
            <select wire:model.live="filterKategori" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm bg-white">
                <option value="semua">Semua</option>
                <option value="izin_sakit">Izin Sakit</option>
                <option value="izin_terlambat">Izin Terlambat</option>
                <option value="izin_pulang_cepat">Pulang Cepat</option>
                <option value="cuti">Cuti</option>
            </select>
        </div>
        {{-- Status --}}
        <div class="min-w-[130px]">
            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Status</label>
            <select wire:model.live="filterStatus" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm bg-white">
                <option value="pending">Menunggu</option>
                <option value="disetujui">Disetujui</option>
                <option value="ditolak">Ditolak</option>
                <option value="semua">Semua</option>
            </select>
        </div>
        {{-- Filter Lokasi (Khusus Super Admin) --}}
        @if($isSuperAdmin && isset($lokasiList) && $lokasiList->isNotEmpty())
        <div class="min-w-[180px]">
            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Lokasi</label>
            <select wire:model.live="filterLokasi" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm bg-white">
                <option value="">🏢 Semua Lokasi</option>
                @foreach($lokasiList as $lok)
                    <option value="{{ $lok->id }}">{{ $lok->jenis_lokasi }}</option>
                @endforeach
            </select>
        </div>
        @endif
    </div>

    {{-- Tabel --}}
    <div class="glass rounded-3xl border border-slate-200/80 shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80">
                        <th class="px-4 py-3 text-left text-[10px] font-extrabold text-slate-500 uppercase tracking-wider">Pegawai</th>
                        <th class="px-4 py-3 text-left text-[10px] font-extrabold text-slate-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-4 py-3 text-left text-[10px] font-extrabold text-slate-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-left text-[10px] font-extrabold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-[10px] font-extrabold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pengajuanList as $p)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-4 py-3">
                                <p class="font-bold text-slate-800 text-xs">{{ $p->pegawai?->nama ?? '-' }}</p>
                                <p class="text-[10px] text-slate-400 font-mono">{{ $p->pegawai?->nip ?? '-' }}</p>
                                @if($isSuperAdmin)
                                    <p class="text-[10px] text-teal-600 font-semibold">{{ $p->pegawai?->lokasi?->jenis_lokasi ?? '-' }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-lg
                                    {{ $p->kategori === 'cuti' ? 'bg-teal-50 text-teal-700' : ($p->kategori === 'izin_sakit' ? 'bg-red-50 text-red-600' : ($p->kategori === 'izin_terlambat' ? 'bg-orange-50 text-orange-600' : 'bg-blue-50 text-blue-600')) }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $p->ikon_kategori }}"/>
                                    </svg>
                                    {{ $p->label_kategori }}
                                </span>
                                @if($p->jam_rencana)
                                    <p class="text-[10px] text-slate-400 mt-0.5">Jam: {{ \Carbon\Carbon::parse($p->jam_rencana)->format('H:i') }} WIB</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-700">
                                <p class="font-semibold">{{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M Y') }}</p>
                                @if($p->tanggal_selesai && $p->tanggal_selesai !== $p->tanggal_mulai)
                                    <p class="text-slate-400">s/d {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full border {{ $p->badge_status }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button wire:click="openDetail({{ $p->id }})"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-teal-50 hover:text-teal-700 text-xs font-bold text-slate-600 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <svg class="w-10 h-10 mx-auto text-slate-200 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-sm text-slate-400 font-bold">Tidak ada pengajuan ditemukan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pengajuanList->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $pengajuanList->links() }}</div>
        @endif
    </div>

    {{-- Modal Detail & Approval --}}
    @if($detailId && $detailPengajuan)
        @teleport('body')
        <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" wire:click.self="closeDetail">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md max-h-[85dvh] sm:max-h-[90vh] flex flex-col overflow-hidden" wire:click.stop>

                {{-- Modal Header --}}
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-white flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center
                            {{ $detailPengajuan->kategori === 'cuti' ? 'bg-teal-50 text-teal-600' : ($detailPengajuan->kategori === 'izin_sakit' ? 'bg-red-50 text-red-500' : ($detailPengajuan->kategori === 'izin_terlambat' ? 'bg-orange-50 text-orange-500' : 'bg-blue-50 text-blue-500')) }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $detailPengajuan->ikon_kategori }}"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-800">{{ $detailPengajuan->label_kategori }}</h3>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $detailPengajuan->badge_status }}">{{ ucfirst($detailPengajuan->status) }}</span>
                        </div>
                    </div>
                    <button wire:click="closeDetail" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Detail Info --}}
                <div class="p-4 sm:p-5 space-y-4 overflow-y-auto flex-1">
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-teal-600 to-emerald-500 text-white font-bold flex items-center justify-center text-xs flex-shrink-0">
                                {{ strtoupper(substr($detailPengajuan->pegawai?->nama ?? 'P', 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-extrabold text-slate-800 text-sm">{{ $detailPengajuan->pegawai?->nama ?? '-' }}</p>
                                <p class="text-[10px] text-slate-400 font-mono">{{ $detailPengajuan->pegawai?->nip ?? '-' }}</p>
                                <p class="text-[10px] text-teal-700 font-semibold">{{ $detailPengajuan->pegawai?->lokasi?->jenis_lokasi ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase">Tanggal Mulai</span>
                            <p class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($detailPengajuan->tanggal_mulai)->format('d M Y') }}</p>
                        </div>
                        @if($detailPengajuan->tanggal_selesai)
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase">Tanggal Selesai</span>
                                <p class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($detailPengajuan->tanggal_selesai)->format('d M Y') }}</p>
                            </div>
                        @endif
                        @if($detailPengajuan->jam_rencana)
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase">Jam Rencana</span>
                                <p class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($detailPengajuan->jam_rencana)->format('H:i') }} WIB</p>
                            </div>
                        @endif
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase">Diajukan</span>
                            <p class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($detailPengajuan->created_at)->format('d M Y') }}</p>
                        </div>
                    </div>

                    <div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase">Alasan</span>
                        <p class="text-sm text-slate-700 mt-1 font-medium">{{ $detailPengajuan->alasan }}</p>
                    </div>

                    @if($detailPengajuan->bukti_dokumen)
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase">Bukti Dokumen</span>
                            <a href="{{ asset('storage/' . $detailPengajuan->bukti_dokumen) }}" target="_blank"
                                class="mt-1 inline-flex items-center gap-1.5 text-xs text-teal-600 font-bold hover:text-teal-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                Lihat Dokumen
                            </a>
                        </div>
                    @endif

                    @if($detailPengajuan->status !== 'pending')
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1">
                            <p class="font-bold text-slate-600">Diproses oleh: <span class="text-teal-700">{{ $detailPengajuan->approvedBy?->nama ?? '-' }}</span></p>
                            @if($detailPengajuan->catatan_admin)
                                <p class="text-slate-500">Catatan: {{ $detailPengajuan->catatan_admin }}</p>
                            @endif
                            <p class="text-slate-400">{{ \Carbon\Carbon::parse($detailPengajuan->approved_at)->format('d M Y, H:i') }}</p>
                        </div>
                    @endif

                    {{-- Form approval (hanya jika masih pending) --}}
                    @if($detailPengajuan->status === 'pending')
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1.5">Catatan Admin (Opsional)</label>
                            <textarea wire:model="catatanAdmin" rows="2" placeholder="Tambahkan catatan..."
                                class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white resize-none"></textarea>
                        </div>

                        @if($actionPending === '')
                            <div class="flex gap-3">
                                <button wire:click="konfirmasiAksi('tolak')"
                                    class="flex-1 py-3 rounded-xl border-2 border-red-200 text-red-600 font-bold text-sm hover:bg-red-50 transition">
                                    ❌ Tolak
                                </button>
                                <button wire:click="konfirmasiAksi('setujui')"
                                    class="flex-1 py-3 rounded-xl bg-gradient-to-r from-green-500 to-emerald-500 text-white font-bold text-sm shadow-lg shadow-green-500/20 hover:from-green-400 hover:to-emerald-400 transition">
                                    ✅ Setujui
                                </button>
                            </div>
                        @else
                            <div class="p-4 rounded-2xl {{ $actionPending === 'setujui' ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' }} border text-center space-y-3">
                                <p class="font-extrabold text-sm {{ $actionPending === 'setujui' ? 'text-green-800' : 'text-red-700' }}">
                                    {{ $actionPending === 'setujui' ? '✅ Konfirmasi Setujui?' : '❌ Konfirmasi Tolak?' }}
                                </p>
                                <p class="text-xs text-slate-600">Tindakan ini tidak dapat dibatalkan.</p>
                                <div class="flex gap-2">
                                    <button wire:click="$set('actionPending','')" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-50">Batal</button>
                                    <button wire:click="prosesAksi" wire:loading.attr="disabled"
                                        class="flex-1 py-2.5 rounded-xl {{ $actionPending === 'setujui' ? 'bg-green-600 hover:bg-green-500' : 'bg-red-500 hover:bg-red-400' }} text-white font-bold text-sm shadow-md transition disabled:opacity-60">
                                        <span wire:loading.remove>Ya, {{ $actionPending === 'setujui' ? 'Setujui' : 'Tolak' }}</span>
                                        <span wire:loading>Memproses...</span>
                                    </button>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        @endteleport
    @endif

</div>
