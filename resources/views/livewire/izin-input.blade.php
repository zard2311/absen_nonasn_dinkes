<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Izin & Cuti</h2>
            <p class="text-sm text-slate-500 mt-0.5">Ajukan izin atau cuti dan pantau status persetujuannya</p>
        </div>
        <button wire:click="openForm"
            class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-emerald-500 hover:from-teal-500 hover:to-emerald-400 text-white font-bold py-2.5 px-5 rounded-xl shadow-lg shadow-teal-500/20 transition-all hover:scale-[1.02] text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Ajukan Izin / Cuti
        </button>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm font-semibold flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-semibold flex items-center gap-2">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="glass p-4 rounded-2xl border border-yellow-200/80 shadow-soft text-center">
            <p class="text-2xl font-extrabold text-yellow-600">{{ $stats['pending'] }}</p>
            <p class="text-xs font-bold text-slate-500 mt-1">Menunggu</p>
        </div>
        <div class="glass p-4 rounded-2xl border border-green-200/80 shadow-soft text-center">
            <p class="text-2xl font-extrabold text-green-600">{{ $stats['disetujui'] }}</p>
            <p class="text-xs font-bold text-slate-500 mt-1">Disetujui</p>
        </div>
        <div class="glass p-4 rounded-2xl border border-red-200/80 shadow-soft text-center">
            <p class="text-2xl font-extrabold text-red-500">{{ $stats['ditolak'] }}</p>
            <p class="text-xs font-bold text-slate-500 mt-1">Ditolak</p>
        </div>
    </div>

    {{-- Modal Form Pengajuan --}}
    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/40 backdrop-blur-sm p-4" wire:click.self="closeForm">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto" wire:click.stop>
                <div class="p-6 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10 rounded-t-3xl">
                    <h3 class="text-lg font-extrabold text-slate-800">{{ $editId ? 'Edit Pengajuan' : 'Ajukan Izin / Cuti' }}</h3>
                    <button wire:click="closeForm" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-6 space-y-5">
                    {{-- Kategori --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Jenis Pengajuan</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach([
                                ['val'=>'izin_sakit','label'=>'Izin Sakit','icon'=>'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z','color'=>'red'],
                                ['val'=>'izin_terlambat','label'=>'Izin Terlambat','icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z','color'=>'orange'],
                                ['val'=>'izin_pulang_cepat','label'=>'Pulang Cepat','icon'=>'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1','color'=>'blue'],
                                ['val'=>'cuti','label'=>'Cuti','icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z','color'=>'teal'],
                            ] as $k)
                                <button type="button" wire:click="$set('kategori','{{ $k['val'] }}')"
                                    class="flex items-center gap-2 p-3 rounded-xl border-2 text-sm font-semibold transition-all
                                    {{ $kategori === $k['val'] ? 'border-teal-500 bg-teal-50 text-teal-800' : 'border-slate-200 bg-white text-slate-600 hover:border-teal-300' }}">
                                    <svg class="w-4 h-4 flex-shrink-0 {{ $kategori === $k['val'] ? 'text-teal-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $k['icon'] }}"/>
                                    </svg>
                                    {{ $k['label'] }}
                                </button>
                            @endforeach
                        </div>
                        @error('kategori') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Jenis Cuti (hanya jika cuti) --}}
                    @if($kategori === 'cuti')
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Jenis Cuti</label>
                            <select wire:model="id_jenis_cuti" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white shadow-sm">
                                <option value="">-- Pilih Jenis Cuti --</option>
                                @foreach($jenisCuti as $jc)
                                    <option value="{{ $jc->id }}">{{ $jc->jenis_cuti }}</option>
                                @endforeach
                            </select>
                            @error('id_jenis_cuti') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    {{-- Tanggal --}}
                    <div class="grid grid-cols-{{ $kategori === 'cuti' ? '2' : '1' }} gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal {{ $kategori === 'cuti' ? 'Mulai' : '' }}</label>
                            <input type="date" wire:model.live="tanggal_mulai"
                                class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white shadow-sm">
                            @error('tanggal_mulai') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        @if($kategori === 'cuti')
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Selesai</label>
                                <input type="date" wire:model="tanggal_selesai"
                                    class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white shadow-sm">
                                @error('tanggal_selesai') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        @endif
                    </div>

                    {{-- Jam (terlambat / pulang cepat) --}}
                    @if(in_array($kategori, ['izin_terlambat', 'izin_pulang_cepat']))
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                {{ $kategori === 'izin_terlambat' ? 'Jam Masuk Rencana' : 'Jam Pulang Rencana' }}
                            </label>
                            <input type="time" wire:model="jam_rencana"
                                class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white shadow-sm">
                            @error('jam_rencana') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    {{-- Alasan --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alasan / Keterangan</label>
                        <textarea wire:model="alasan" rows="3" placeholder="Jelaskan alasan pengajuan Anda..."
                            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 bg-white shadow-sm resize-none"></textarea>
                        @error('alasan') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Upload bukti --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Bukti Dokumen <span class="text-slate-400 font-normal">(Opsional, JPG/PNG/PDF maks 2MB)</span>
                        </label>
                        <input type="file" wire:model="bukti_dokumen" accept=".jpg,.jpeg,.png,.pdf"
                            class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer">
                        @error('bukti_dokumen') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        <div wire:loading wire:target="bukti_dokumen" class="text-xs text-teal-600 mt-1">Mengunggah...</div>
                    </div>
                </div>

                <div class="p-6 pt-0 flex gap-3">
                    <button wire:click="closeForm" class="flex-1 py-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-50 transition">Batal</button>
                    <button wire:click="simpan" wire:loading.attr="disabled"
                        class="flex-1 py-3 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-500 text-white font-bold text-sm shadow-lg shadow-teal-500/20 hover:from-teal-500 hover:to-emerald-400 transition disabled:opacity-60">
                        <span wire:loading.remove wire:target="simpan">{{ $editId ? 'Perbarui' : 'Kirim Pengajuan' }}</span>
                        <span wire:loading wire:target="simpan">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Filter tab status --}}
    <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-hide">
        @foreach(['semua'=>'Semua','pending'=>'⏳ Menunggu','disetujui'=>'✅ Disetujui','ditolak'=>'❌ Ditolak'] as $val => $label)
            <button wire:click="$set('filterStatus','{{ $val }}')"
                class="flex-shrink-0 px-4 py-2 rounded-xl text-xs font-bold border transition
                {{ $filterStatus === $val ? 'bg-teal-600 text-white border-teal-600 shadow-md' : 'bg-white text-slate-600 border-slate-200 hover:border-teal-300' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- Daftar Pengajuan --}}
    <div class="glass rounded-3xl border border-slate-200/80 shadow-soft overflow-hidden">
        @forelse($pengajuanList as $p)
            <div class="p-4 sm:p-5 border-b border-slate-100 last:border-0 hover:bg-slate-50/60 transition">
                <div class="flex items-start gap-3 sm:gap-4">
                    {{-- Icon kategori --}}
                    <div class="w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center
                        {{ $p->kategori === 'cuti' ? 'bg-teal-50 text-teal-600' : ($p->kategori === 'izin_sakit' ? 'bg-red-50 text-red-500' : ($p->kategori === 'izin_terlambat' ? 'bg-orange-50 text-orange-500' : 'bg-blue-50 text-blue-500')) }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $p->ikon_kategori }}"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="text-sm font-extrabold text-slate-800">{{ $p->label_kategori }}</span>
                            @if($p->kategori === 'cuti' && $p->id_jenis_cuti)
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-teal-100 text-teal-800 border border-teal-200">
                                    {{ DB::table('jenis_cuti')->where('id', $p->id_jenis_cuti)->value('jenis_cuti') ?? '' }}
                                </span>
                            @endif
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $p->badge_status }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 font-mono">
                            {{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M Y') }}
                            @if($p->tanggal_selesai && $p->tanggal_selesai !== $p->tanggal_mulai)
                                – {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') }}
                                <span class="ml-1 font-semibold text-teal-600">
                                    ({{ \Carbon\Carbon::parse($p->tanggal_mulai)->diffInDays(\Carbon\Carbon::parse($p->tanggal_selesai)) + 1 }} hari)
                                </span>
                            @endif
                            @if($p->jam_rencana)
                                · Jam {{ \Carbon\Carbon::parse($p->jam_rencana)->format('H:i') }} WIB
                            @endif
                        </p>
                        <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $p->alasan }}</p>
                        @if($p->catatan_admin)
                            <p class="text-xs text-slate-500 italic mt-1">Catatan admin: {{ $p->catatan_admin }}</p>
                        @endif
                        <p class="text-[10px] text-slate-400 mt-1.5">Diajukan {{ \Carbon\Carbon::parse($p->created_at)->diffForHumans() }}</p>
                    </div>
                    {{-- Tombol edit/batal (hanya pending) --}}
                    @if($p->status === 'pending')
                        <div class="flex gap-1.5 flex-shrink-0">
                            <button wire:click="editPengajuan({{ $p->id }})"
                                class="w-8 h-8 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                            <button wire:click="batalPengajuan({{ $p->id }})"
                                onclick="return confirm('Batalkan pengajuan ini?')"
                                class="w-8 h-8 rounded-lg bg-red-50 hover:bg-red-100 text-red-500 flex items-center justify-center transition" title="Batalkan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-slate-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-sm font-bold text-slate-400">Belum ada pengajuan</p>
                <p class="text-xs text-slate-400 mt-1">Klik "Ajukan Izin / Cuti" untuk membuat pengajuan baru</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($pengajuanList->hasPages())
        <div class="mt-2">{{ $pengajuanList->links() }}</div>
    @endif

</div>
