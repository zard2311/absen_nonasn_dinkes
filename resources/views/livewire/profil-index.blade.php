<div class="space-y-6 max-w-5xl mx-auto pb-12">

    {{-- Popup Notifikasi Berhasil --}}
    @if (session()->has('success_profil') || session()->has('success_akun'))
        @php
            $isAkunSuccess = session()->has('success_akun');
            $popupTitle    = $isAkunSuccess ? session('success_akun') : session('success_profil');
            $popupSubtitle = $isAkunSuccess
                ? 'Kredensial login Anda telah diperbarui secara aman.'
                : 'Perubahan data profil kepegawaian Anda telah berhasil disimpan.';
        @endphp
        <div
            wire:key="profil-success-popup-{{ uniqid() }}"
            x-data="{ showSuccessPopup: true }"
            @keydown.escape.window="showSuccessPopup = false"
        >
            <template x-teleport="body">
                <div
                    x-show="showSuccessPopup"
                    x-transition:enter="ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
                    @click.self="showSuccessPopup = false"
                    role="dialog"
                    aria-modal="true"
                >
                    <div
                        x-show="showSuccessPopup"
                        x-transition:enter="ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                        class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-sm p-6 text-center space-y-4"
                        @click.stop
                    >
                        <div class="w-16 h-16 mx-auto rounded-2xl {{ $isAkunSuccess ? 'bg-teal-50 text-teal-600 border-teal-100' : 'bg-emerald-50 text-emerald-600 border-emerald-100' }} border flex items-center justify-center shadow-xs">
                            @if($isAkunSuccess)
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            @else
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            @endif
                        </div>

                        <div class="space-y-1.5">
                            <h3 class="text-base font-extrabold text-slate-800">Pembaruan Berhasil</h3>
                            <p class="text-sm font-semibold {{ $isAkunSuccess ? 'text-teal-700' : 'text-emerald-700' }}">{{ $popupTitle }}</p>
                            <p class="text-xs text-slate-500 leading-relaxed">{{ $popupSubtitle }}</p>
                        </div>

                        <button
                            type="button"
                            @click="showSuccessPopup = false"
                            class="w-full py-2.5 px-5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-500 hover:from-teal-700 hover:to-emerald-600 text-white font-bold text-sm shadow-md shadow-teal-500/25 transition active:scale-95 cursor-pointer"
                        >
                            OK, Mengerti
                        </button>
                    </div>
                </div>
            </template>
        </div>
    @endif

    {{-- Banner Header Profil --}}
    <div class="glass rounded-3xl border border-slate-200/80 overflow-hidden shadow-soft">
        <div class="h-32 sm:h-40 bg-gradient-to-r from-teal-700 via-teal-600 to-emerald-600 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
            <div class="absolute left-10 top-0 w-32 h-32 rounded-full bg-teal-400/20 blur-xl pointer-events-none"></div>
        </div>

        <div class="px-5 sm:px-8 pb-6 pt-0 relative">
            <div class="flex flex-col sm:flex-row items-center sm:items-end justify-between -mt-16 sm:-mt-20 gap-4 mb-4">
                {{-- Foto Avatar dengan Tombol Ganti Foto --}}
                <div class="flex flex-col items-center sm:items-start group">
                    <div class="relative">
                        <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-3xl bg-white p-1.5 shadow-xl border-2 border-white ring-4 ring-slate-100 flex items-center justify-center overflow-hidden">
                            @if ($foto_upload)
                                <img src="{{ $foto_upload->temporaryUrl() }}" alt="Preview Foto" class="w-full h-full object-cover rounded-2xl">
                            @elseif ($foto)
                                <img src="{{ route('media.profil', $foto) }}" alt="Foto Profil" class="w-full h-full object-cover rounded-2xl" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($nama) }}&background=0f766e&color=fff';">
                            @else
                                <div class="w-full h-full rounded-2xl bg-gradient-to-tr from-teal-500 to-emerald-500 text-white font-extrabold text-3xl sm:text-4xl flex items-center justify-center shadow-inner">
                                    {{ strtoupper(substr($nama ?: ($username ?: 'U'), 0, 2)) }}
                                </div>
                            @endif
                        </div>

                        {{-- Tombol Kamera Upload --}}
                        <label 
                            for="upload-avatar-input" 
                            class="absolute bottom-0 right-0 w-9 h-9 rounded-xl bg-teal-600 hover:bg-teal-700 text-white flex items-center justify-center shadow-lg border-2 border-white cursor-pointer transition active:scale-95 group-hover:scale-110"
                            title="Unggah Foto Profil Baru"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </label>
                        <input type="file" id="upload-avatar-input" wire:model="foto_upload" accept="image/*" class="hidden">
                    </div>

                    {{-- Loading Indicator saat upload foto --}}
                    <div wire:loading wire:target="foto_upload" class="mt-2 text-[11px] text-teal-600 font-bold flex items-center gap-1.5">
                        <svg class="animate-spin h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>Mengunggah foto...</span>
                    </div>

                    @if ($foto && !$foto_upload)
                        <button 
                            type="button" 
                            wire:click="hapusFoto" 
                            wire:confirm="Yakin ingin menghapus foto profil Anda?"
                            class="mt-1 text-[11px] font-semibold text-rose-500 hover:text-rose-700 hover:underline cursor-pointer"
                        >
                            Hapus Foto
                        </button>
                    @endif

                    @error('foto_upload')
                        <span class="text-[11px] text-rose-500 font-bold mt-1">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Ringkasan Identitas --}}
                <div class="flex-1 text-center sm:text-left min-w-0">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight truncate">{{ $nama }}</h1>
                        <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-bold rounded-full w-fit mx-auto sm:mx-0 {{ auth()->user()->isSuperAdmin() ? 'bg-amber-100 text-amber-800 border border-amber-200' : (auth()->user()->isAdminUptd() ? 'bg-teal-100 text-teal-800 border border-teal-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200') }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ auth()->user()->isSuperAdmin() ? 'bg-amber-500' : (auth()->user()->isAdminUptd() ? 'bg-teal-500' : 'bg-emerald-500') }}"></span>
                            {{ $role_title }}
                        </span>
                    </div>

                    <p class="text-xs sm:text-sm text-slate-500 mt-1 flex flex-wrap items-center justify-center sm:justify-start gap-3">
                        <span class="font-mono font-medium">NIP: {{ $nip ?: '-' }}</span>
                        <span>&bull;</span>
                        <span class="font-semibold text-teal-700">📍 {{ $nama_lokasi }}</span>
                    </p>
                </div>
            </div>

            {{-- Navigasi Tab Profil --}}
            <div class="flex items-center gap-2 border-b border-slate-200/80 pt-2 overflow-x-auto">
                <button 
                    type="button" 
                    wire:click="$set('activeTab', 'biodata')"
                    class="px-4 py-2.5 text-xs sm:text-sm font-bold border-b-2 transition whitespace-nowrap cursor-pointer {{ $activeTab === 'biodata' ? 'border-teal-600 text-teal-700' : 'border-transparent text-slate-500 hover:text-slate-800' }}"
                >
                    👤 Biodata & Kontak
                </button>
                <button 
                    type="button" 
                    wire:click="$set('activeTab', 'kepegawaian')"
                    class="px-4 py-2.5 text-xs sm:text-sm font-bold border-b-2 transition whitespace-nowrap cursor-pointer {{ $activeTab === 'kepegawaian' ? 'border-teal-600 text-teal-700' : 'border-transparent text-slate-500 hover:text-slate-800' }}"
                >
                    🏢 Alamat & Kepegawaian
                </button>
                <button 
                    type="button" 
                    wire:click="$set('activeTab', 'keamanan')"
                    class="px-4 py-2.5 text-xs sm:text-sm font-bold border-b-2 transition whitespace-nowrap cursor-pointer {{ $activeTab === 'keamanan' ? 'border-teal-600 text-teal-700' : 'border-transparent text-slate-500 hover:text-slate-800' }}"
                >
                    🔒 Username & Password
                </button>
            </div>
        </div>
    </div>

    {{-- TAB 1: BIODATA & KONTAK --}}
    @if ($activeTab === 'biodata')
        <form wire:submit="simpanProfil" class="glass rounded-3xl p-5 sm:p-8 border border-slate-200/80 shadow-soft space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-base font-extrabold text-slate-800">Identitas Diri & Kontak Pegawai</h3>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi pribadi dan kontak resmi Anda untuk administrasi kepegawaian.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Nama Lengkap --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        wire:model="nama" 
                        class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 font-medium shadow-2xs"
                        placeholder="Contoh: Dr. Budi Santoso, Sp.A"
                    >
                    @error('nama') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                {{-- NIP --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        NIP / Nomor Pegawai
                    </label>
                    <input 
                        type="text" 
                        wire:model="nip" 
                        class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 font-mono shadow-2xs"
                        placeholder="198001012005011001"
                    >
                    @error('nip') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                {{-- NIK --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        NIK (KTP)
                    </label>
                    <input 
                        type="text" 
                        wire:model="nik" 
                        maxlength="16"
                        class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 font-mono shadow-2xs"
                        placeholder="3201xxxxxxxxxxxx"
                    >
                    @error('nik') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                {{-- Tempat Lahir --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tempat Lahir
                    </label>
                    <input 
                        type="text" 
                        wire:model="tempat_lahir" 
                        class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs"
                        placeholder="Bandung"
                    >
                    @error('tempat_lahir') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                {{-- Tanggal Lahir --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tanggal Lahir
                    </label>
                    <input 
                        type="date" 
                        wire:model="tgl_lahir" 
                        class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs"
                    >
                    @error('tgl_lahir') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                {{-- Jenis Kelamin --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jenis Kelamin
                    </label>
                    <select 
                        wire:model="jenis_kelamin"
                        class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs font-medium"
                    >
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="1">Laki-laki</option>
                        <option value="2">Perempuan</option>
                    </select>
                    @error('jenis_kelamin') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                {{-- Agama --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Agama
                    </label>
                    <select 
                        wire:model="jenis_agama"
                        class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs font-medium"
                    >
                        <option value="">-- Pilih Agama --</option>
                        @foreach ($agamaList as $a)
                            <option value="{{ $a->id }}">{{ $a->jenis_agama }}</option>
                        @endforeach
                    </select>
                    @error('jenis_agama') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Alamat Email
                    </label>
                    <input 
                        type="email" 
                        wire:model="email" 
                        class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs"
                        placeholder="pegawai@diskes.jabarprov.go.id"
                    >
                    @error('email') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                {{-- No. HP / WhatsApp --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        No. HP / WhatsApp
                    </label>
                    <input 
                        type="text" 
                        wire:model="hp" 
                        class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 font-mono shadow-2xs"
                        placeholder="08xxxxxxxxxx"
                    >
                    @error('hp') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button 
                    type="submit" 
                    wire:loading.attr="disabled"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-700 hover:to-teal-600 text-white font-bold text-sm shadow-md shadow-teal-500/25 transition active:scale-95 cursor-pointer"
                >
                    <span wire:loading.remove wire:target="simpanProfil">Simpan Perubahan</span>
                    <span wire:loading wire:target="simpanProfil">Menyimpan...</span>
                </button>
            </div>
        </form>
    @endif

    {{-- TAB 2: ALAMAT & KEPEGAWAIAN --}}
    @if ($activeTab === 'kepegawaian')
        <form wire:submit="simpanProfil" class="space-y-6">
            {{-- Kartu Ringkasan Penempatan Kerja (Read Only) --}}
            <div class="glass rounded-3xl p-5 sm:p-6 border border-teal-200/60 bg-teal-50/30 shadow-soft">
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center text-xs font-bold">🏛️</span>
                    <h3 class="text-sm font-extrabold text-teal-900 uppercase tracking-wider">Status Penempatan & Jabatan Resmi (Data Induk)</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-xs">
                    <div class="p-3 bg-white rounded-xl border border-slate-200/70 shadow-2xs">
                        <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Lokasi Kerja / Faskes</p>
                        <p class="font-extrabold text-slate-800 mt-0.5 text-sm">{{ $nama_lokasi }}</p>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-slate-200/70 shadow-2xs">
                        <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Unit Kerja / Ruangan</p>
                        <p class="font-extrabold text-slate-800 mt-0.5 text-sm">{{ $nama_unitkerja }}</p>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-teal-300 shadow-2xs">
                        <div class="flex items-center justify-between gap-1 mb-1">
                            <p class="text-slate-500 font-bold uppercase tracking-wider text-[10px]">Jabatan</p>
                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-teal-50 text-teal-700 border border-teal-200">Dapat diubah</span>
                        </div>
                        <select
                            wire:model="jabatan"
                            class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-lg px-2.5 py-1.5 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-teal-500"
                        >
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach ($jabatanList as $j)
                                <option value="{{ $j->id }}">{{ $j->jenis_jabatan }}</option>
                            @endforeach
                        </select>
                        @error('jabatan') <span class="text-[10px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-slate-200/70 shadow-2xs">
                        <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Status Kepegawaian</p>
                        <p class="font-extrabold text-slate-800 mt-0.5 text-sm">{{ $status_kepegawaian }}</p>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-slate-200/70 shadow-2xs">
                        <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Jadwal Shift Default</p>
                        <p class="font-extrabold text-slate-800 mt-0.5 text-sm">{{ $jam_kerja_default }}</p>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-slate-200/70 shadow-2xs">
                        <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Hak Akses Akun</p>
                        <p class="font-extrabold text-teal-700 mt-0.5 text-sm">{{ $role_title }}</p>
                    </div>
                </div>
            </div>

            {{-- Form Alamat Domisili & Administrasi --}}
            <div class="glass rounded-3xl p-5 sm:p-8 border border-slate-200/80 shadow-soft space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h3 class="text-base font-extrabold text-slate-800">Alamat Domisili & Nomor Administrasi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Lengkapi data tempat tinggal dan nomor kepesertaan jaminan sosial Anda.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Alamat --}}
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alamat Tempat Tinggal Lengkap
                        </label>
                        <textarea 
                            wire:model="alamat" 
                            rows="2"
                            class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs"
                            placeholder="Jl. Merdeka No. 123..."
                        ></textarea>
                        @error('alamat') <span class="text-[11px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    {{-- RT & RW --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            RT / RW
                        </label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" wire:model="rt" placeholder="RT: 01" class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 font-mono shadow-2xs">
                            <input type="text" wire:model="rw" placeholder="RW: 05" class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 font-mono shadow-2xs">
                        </div>
                    </div>

                    {{-- Kelurahan / Desa --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kelurahan / Desa
                        </label>
                        <input type="text" wire:model="desa" placeholder="Kelurahan" class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs">
                    </div>

                    {{-- Kecamatan --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kecamatan
                        </label>
                        <input type="text" wire:model="kecamatan" placeholder="Kecamatan" class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs">
                    </div>

                    {{-- Kota / Kabupaten --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kota / Kabupaten
                        </label>
                        <input type="text" wire:model="kota" placeholder="Kota Bandung" class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs">
                    </div>

                    {{-- Provinsi --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Provinsi
                        </label>
                        <input type="text" wire:model="provinsi" placeholder="Jawa Barat" class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs">
                    </div>

                    {{-- No. Karpeg --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nomor Kartu Pegawai (Karpeg)
                        </label>
                        <input type="text" wire:model="no_karpeg" placeholder="Nomor Karpeg" class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 font-mono shadow-2xs">
                    </div>

                    {{-- NPWP --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            NPWP
                        </label>
                        <input type="text" wire:model="npwp" placeholder="00.000.000.0-000.000" class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 font-mono shadow-2xs">
                    </div>

                    {{-- BPJS Kesehatan --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            BPJS Kesehatan
                        </label>
                        <input type="text" wire:model="bpjs_kesehatan" placeholder="Nomor BPJS Kesehatan" class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 font-mono shadow-2xs">
                    </div>

                    {{-- BPJS Ketenagakerjaan --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            BPJS Ketenagakerjaan
                        </label>
                        <input type="text" wire:model="bpjs_ketenagakerjaan" placeholder="Nomor BPJS Ketenagakerjaan" class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 font-mono shadow-2xs">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button 
                        type="submit" 
                        wire:loading.attr="disabled"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-700 hover:to-teal-600 text-white font-bold text-sm shadow-md shadow-teal-500/25 transition active:scale-95 cursor-pointer"
                    >
                        <span wire:loading.remove wire:target="simpanProfil">Simpan Perubahan</span>
                        <span wire:loading wire:target="simpanProfil">Menyimpan...</span>
                    </button>
                </div>
            </div>
        </form>
    @endif

    {{-- TAB 3: USERNAME & PASSWORD --}}
    @if ($activeTab === 'keamanan')
        <form wire:submit="simpanAkun" class="glass rounded-3xl p-5 sm:p-8 border border-slate-200/80 shadow-soft space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-base font-extrabold text-slate-800">Keamanan Akun & Kredensial Login</h3>
                <p class="text-xs text-slate-500 mt-0.5">Ubah username atau password yang Anda gunakan untuk masuk ke aplikasi Haimob.</p>
            </div>

            <div class="max-w-xl space-y-5">
                @if(session('must_change_password') || session('warning_password'))
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs space-y-1.5 shadow-2xs">
                        <p class="font-extrabold flex items-center gap-1.5 text-rose-700">
                            <span>⚠️</span> Perhatian Keamanan Akun
                        </p>
                        <p class="text-rose-700 leading-relaxed">
                            {{ session('warning_password') ?? 'Kata sandi Anda saat ini belum memenuhi kebijakan keamanan terbaru (minimal 12 karakter dengan huruf kapital, huruf nonkapital, angka, dan karakter spesial). Harap segera perbarui kata sandi Anda.' }}
                        </p>
                    </div>
                @endif

                {{-- Username --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Username Login <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <input 
                            type="text" 
                            wire:model="username" 
                            class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 text-slate-800 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 font-semibold shadow-2xs"
                            placeholder="username.anda"
                        >
                    </div>
                    @error('username') <span class="text-[11px] text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                    <p class="text-[11px] text-slate-400 mt-1">Username harus unik dan digunakan saat masuk aplikasi.</p>
                </div>

                <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 text-amber-900 text-xs space-y-1">
                    <p class="font-bold flex items-center gap-1.5">
                        <span>🛡️</span> Ganti Password
                    </p>
                    <p class="text-amber-700 leading-relaxed">
                        Kosongkan bidang password jika Anda <strong>hanya ingin mengubah username</strong> dan tidak ingin mengganti password.
                    </p>
                </div>

                {{-- Password Saat Ini --}}
                <div x-data="{ show: false }">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Password Saat Ini
                    </label>
                    <div class="relative">
                        <input 
                            :type="show ? 'text' : 'password'"
                            wire:model="current_password" 
                            class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl pl-4 pr-11 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs"
                            placeholder="Ketik password lama untuk verifikasi"
                        >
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
                    @error('current_password') <span class="text-[11px] text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>

                {{-- Password Baru --}}
                <div x-data="{ pwd: '', show: false }">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Password Baru
                    </label>
                    <div class="relative">
                        <input 
                            :type="show ? 'text' : 'password'"
                            wire:model="new_password"
                            @input="pwd = $event.target.value"
                            class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl pl-4 pr-11 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs"
                            placeholder="Minimal 12 karakter (kapital, nonkapital, angka, simbol)"
                        >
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
                    @error('new_password') <span class="text-[11px] text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror

                    <div class="mt-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-[11px] space-y-1">
                        <p class="font-bold text-slate-600 mb-1">Ketentuan Kata Sandi:</p>
                        <p :class="pwd.length >= 12 ? 'text-emerald-600 font-semibold' : 'text-slate-500'">
                            <span x-text="pwd.length >= 12 ? '✓' : '○'"></span> Minimal 12 karakter
                        </p>
                        <p :class="/[A-Z]/.test(pwd) ? 'text-emerald-600 font-semibold' : 'text-slate-500'">
                            <span x-text="/[A-Z]/.test(pwd) ? '✓' : '○'"></span> Mengandung minimal 1 huruf kapital (A-Z)
                        </p>
                        <p :class="/[a-z]/.test(pwd) ? 'text-emerald-600 font-semibold' : 'text-slate-500'">
                            <span x-text="/[a-z]/.test(pwd) ? '✓' : '○'"></span> Mengandung minimal 1 huruf nonkapital (a-z)
                        </p>
                        <p :class="/[0-9]/.test(pwd) ? 'text-emerald-600 font-semibold' : 'text-slate-500'">
                            <span x-text="/[0-9]/.test(pwd) ? '✓' : '○'"></span> Mengandung minimal 1 angka (0-9)
                        </p>
                        <p :class="/[^A-Za-z0-9\s]/.test(pwd) ? 'text-emerald-600 font-semibold' : 'text-slate-500'">
                            <span x-text="/[^A-Za-z0-9\s]/.test(pwd) ? '✓' : '○'"></span> Mengandung minimal 1 karakter spesial (!@#$%^&* dll)
                        </p>
                    </div>
                </div>

                {{-- Konfirmasi Password Baru --}}
                <div x-data="{ show: false }">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Ulangi Password Baru
                    </label>
                    <div class="relative">
                        <input 
                            :type="show ? 'text' : 'password'"
                            wire:model="new_password_confirmation" 
                            class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl pl-4 pr-11 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs"
                            placeholder="Ulangi password baru"
                        >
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
                    @error('new_password_confirmation') <span class="text-[11px] text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button 
                    type="submit" 
                    wire:loading.attr="disabled"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-700 hover:to-teal-600 text-white font-bold text-sm shadow-md shadow-teal-500/25 transition active:scale-95 cursor-pointer"
                >
                    <span wire:loading.remove wire:target="simpanAkun">Perbarui Kredensial Login</span>
                    <span wire:loading wire:target="simpanAkun">Menyimpan...</span>
                </button>
            </div>
        </form>
    @endif

</div>
