<div
    x-data="kegiatanApp('{{ csrf_token() }}', {{ $hasAbsenHariIni ? 'true' : 'false' }}, {{ ($isBebasAbsen ?? $isAdmin) ? 'true' : 'false' }})"
    x-init="initDefaultTimes()"
    class="max-w-4xl mx-auto space-y-6"
>
    {{-- Header Banner --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-teal-600 to-emerald-500 text-white flex items-center justify-center shadow-lg shadow-teal-500/25 flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Input Kegiatan Harian</h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium">Catat uraian aktivitas kerja secara fleksibel untuk hari ini atau tanggal sebelumnya</p>
            </div>
        </div>

        {{-- Tanggal Hari Ini Chip --}}
        <div class="flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-white border border-slate-200/80 shadow-sm self-start sm:self-auto text-xs font-bold text-slate-700">
            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span>Hari ini: {{ $todayFormatted }}</span>
        </div>
    </div>

    {{-- Peringatan Kritis Jika Belum Absen Masuk Hari Ini --}}
    @if(!$hasAbsenHariIni && !($isBebasAbsen ?? $isAdmin))
        <div class="glass rounded-2xl p-5 border-2 border-amber-300 bg-gradient-to-r from-amber-50 to-orange-50/60 shadow-soft flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-amber-900">Perhatian: Anda Belum Melakukan Absen Masuk Hari Ini!</h3>
                    <p class="text-xs text-amber-800 mt-0.5 leading-relaxed">
                        Sesuai ketentuan kedisiplinan kerja, Anda <strong>wajib melakukan presensi masuk</strong> terlebih dahulu sebelum dapat menginput kegiatan harian.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('absen.input') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-xs shadow-md shadow-amber-500/25 transition flex-shrink-0"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Absen Masuk Sekarang
            </a>
        </div>
    @endif

    {{-- Flash Notifications --}}
    @if(session()->has('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2.5 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center gap-2.5 shadow-sm">
            <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Form Input Kegiatan --}}
    <div class="glass rounded-2xl p-6 border border-slate-200/80 shadow-soft space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 flex-wrap gap-2">
            <h2 class="text-xs font-bold text-slate-600 uppercase tracking-wider flex items-center gap-2">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Formulir Tambah Kegiatan
            </h2>
            <span class="text-[11px] font-semibold text-teal-700 bg-teal-50 px-2.5 py-1 rounded-lg border border-teal-200/60">
                📅 Tanggal Bebas Dipilih
            </span>
        </div>

        <form @submit.prevent="submitForm()" class="space-y-4">
            {{-- Pilihan Tanggal Kegiatan (Fleksibel) --}}
            <div class="p-4 rounded-xl bg-teal-50/50 border border-teal-200/70 space-y-2">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <label class="block text-xs font-extrabold text-teal-900 uppercase tracking-wider">
                        Tanggal Kegiatan Dilaksanakan <span class="text-rose-500">*</span>
                    </label>
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="setFormDateToday()"
                            class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-white hover:bg-teal-100 text-teal-800 border border-teal-200 shadow-2xs transition cursor-pointer"
                        >
                            Hari Ini
                        </button>
                        <button
                            type="button"
                            @click="setFormDateYesterday()"
                            class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-white hover:bg-teal-100 text-slate-700 border border-teal-200 shadow-2xs transition cursor-pointer"
                        >
                            Kemarin
                        </button>
                    </div>
                </div>

                <div class="relative">
                    <input
                        type="date"
                        x-model="form.tanggal"
                        required
                        class="w-full px-4 py-2.5 bg-white border border-teal-300 rounded-xl text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                    >
                </div>
                <p class="text-[11px] text-teal-800 font-medium">
                    @if($isBebasAbsen ?? $isAdmin)
                        💡 Pilih tanggal pelaksanaan kegiatan (bisa hari ini atau tanggal lampau yang belum sempat diinput).
                    @else
                        💡 Pilih tanggal pelaksanaan kegiatan (bisa hari ini atau tanggal lampau yang belum sempat diinput). Pastikan Anda telah memiliki data absen masuk pada tanggal tersebut.
                    @endif
                </p>
            </div>

            {{-- Waktu Mulai & Selesai --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jam Mulai <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="time"
                            x-model="form.jam_mulai"
                            required
                            class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jam Selesai <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="time"
                            x-model="form.jam_selesai"
                            required
                            class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                        >
                    </div>
                </div>
            </div>

            {{-- Tempat & Jenis Kegiatan --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tempat / Lokasi Kegiatan <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        x-model="form.tempat"
                        maxlength="50"
                        required
                        placeholder="Contoh: Ruang Rapat Lt. 2 / Dinkes Jabar"
                        class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm font-medium"
                    >
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Jenis Kegiatan
                    </label>
                    <select
                        x-model="form.jenis"
                        class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm"
                    >
                        <option value="1">Kegiatan Utama (Tupoksi)</option>
                        <option value="2">Kegiatan Tambahan</option>
                    </select>
                </div>
            </div>

            {{-- Uraian Kegiatan --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Uraian / Deskripsi Kegiatan <span class="text-rose-500">*</span>
                </label>
                <textarea
                    x-model="form.kegiatan"
                    required
                    rows="3"
                    placeholder="Tuliskan secara jelas aktivitas pekerjaan yang Anda laksanakan..."
                    class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-sm font-medium"
                ></textarea>
            </div>

            {{-- Lampiran Foto Dokumentasi --}}
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Foto Dokumentasi Kegiatan <span class="text-slate-400 font-normal lowercase">(foto pekerjaan / rapat / kegiatan)</span>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    {{-- Input File Galeri --}}
                    <div>
                        <input
                            type="file"
                            accept="image/*"
                            id="fotoKegiatanInput"
                            @change="handleFileChange($event)"
                            class="hidden"
                        >
                        <label
                            for="fotoKegiatanInput"
                            class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-slate-300 hover:border-teal-400 bg-slate-50 hover:bg-teal-50/40 rounded-xl cursor-pointer transition text-center"
                        >
                            <svg class="w-6 h-6 text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="text-xs font-bold text-slate-700">Pilih Berkas Foto</span>
                            <span class="text-[10px] text-slate-400">JPG, PNG maksimal 5 MB</span>
                        </label>
                    </div>

                    {{-- Ambil Langsung via Kamera Webcam --}}
                    <div>
                        <button
                            type="button"
                            @click="openWebcam()"
                            class="w-full h-full flex flex-col items-center justify-center p-4 border-2 border-dashed border-slate-300 hover:border-teal-400 bg-slate-50 hover:bg-teal-50/40 rounded-xl cursor-pointer transition text-center"
                        >
                            <svg class="w-6 h-6 text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-xs font-bold text-slate-700">Gunakan Kamera Langsung</span>
                            <span class="text-[10px] text-slate-400">Ambil foto via webcam perangkat</span>
                        </button>
                    </div>
                </div>

                {{-- Popup Fullscreen Kamera (Depan & Belakang) — Teleport ke body agar di atas Mobile Bottom Nav --}}
                <template x-teleport="body">
                    <div
                        x-show="showWebcam"
                        x-cloak
                        x-transition.opacity
                        class="fixed inset-0 z-[9999] h-[100dvh] w-screen bg-black flex flex-col"
                        @keydown.escape.window="if (showWebcam) closeWebcam()"
                    >
                    {{-- Header Kontrol Kamera --}}
                    <div class="flex items-center justify-between px-4 py-3 bg-black/75 text-white border-b border-white/10 z-10">
                        <button
                            type="button"
                            @click="closeWebcam()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold transition cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Tutup
                        </button>

                        <span class="text-xs font-extrabold tracking-wide px-3 py-1 rounded-full bg-white/10 text-teal-300" x-text="facingMode === 'user' ? '🤳 Kamera Depan' : '📷 Kamera Belakang'"></span>

                        <button
                            type="button"
                            @click="switchCamera()"
                            :disabled="switchingCamera"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-teal-600 hover:bg-teal-500 text-white text-xs font-bold shadow transition cursor-pointer disabled:opacity-50"
                            title="Ganti Kamera Depan / Belakang"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Putar Kamera
                        </button>
                    </div>

                    {{-- Area Preview Kamera Luas --}}
                    <div class="flex-1 relative overflow-hidden bg-black flex items-center justify-center">
                        <video
                            id="kegiatanCamera"
                            autoplay
                            playsinline
                            muted
                            class="w-full h-full object-cover"
                            :class="facingMode === 'user' ? '-scale-x-100' : ''"
                        ></video>
                        <canvas id="kegiatanCanvas" class="hidden"></canvas>
                    </div>

                    {{-- Tombol Ambil Foto di Bawah --}}
                    <div class="px-5 pt-4 pb-6 bg-black/85 border-t border-white/10 flex items-center justify-center gap-4 z-10 flex-shrink-0">
                        <button
                            type="button"
                            @click="closeWebcam()"
                            class="px-5 py-3 bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs rounded-2xl transition cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            @click="captureWebcam()"
                            class="flex-1 max-w-xs py-3.5 px-6 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-emerald-500/30 flex items-center justify-center gap-2 transition active:scale-95 cursor-pointer"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Ambil Foto
                        </button>
                    </div>
                </div>
                </template>

                {{-- Thumbnail Preview Foto yang Dipilih --}}
                <div x-show="previewUrl" x-transition class="flex items-center gap-3 p-3 bg-teal-50/60 border border-teal-200 rounded-xl">
                    <img :src="previewUrl" class="w-14 h-14 rounded-lg object-cover border border-white shadow-xs" alt="Preview Foto">
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-slate-800" x-text="fileName || 'Foto Kegiatan Terlampir'"></p>
                        <p class="text-[11px] text-teal-700 font-semibold">Siap diunggah bersama laporan kegiatan</p>
                    </div>
                    <button type="button" @click="clearPhoto()" class="text-xs text-rose-600 hover:text-rose-700 font-bold p-1">
                        Hapus Foto
                    </button>
                </div>
            </div>

            {{-- Feedback Alert Box (Termasuk tombol link langsung jika belum absen) --}}
            <div
                x-show="resultMessage !== ''"
                x-transition
                class="p-4 rounded-xl text-xs font-bold text-center border shadow-sm space-y-2"
                :class="resultSuccess ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-rose-50 text-rose-800 border-rose-200'"
            >
                <p x-text="resultMessage"></p>
                <div x-show="hasNotAbsen" class="pt-1">
                    <a
                        href="{{ route('absen.input') }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs shadow transition"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        Buka Menu Absen Harian Sekarang
                    </a>
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="pt-2">
                <button
                    type="submit"
                    :disabled="submitting"
                    class="w-full flex items-center justify-center gap-2 py-3 px-5 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white font-extrabold text-sm rounded-xl shadow-md shadow-teal-500/25 transition active:scale-98 disabled:opacity-50 cursor-pointer"
                >
                    <span x-show="!submitting" class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Simpan Kegiatan
                    </span>
                    <span x-show="submitting" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Menyimpan Kegiatan...
                    </span>
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Riwayat Kegiatan Sesuai Tanggal yang Dipilih --}}
    <div class="glass rounded-2xl p-6 border border-slate-200/80 shadow-soft space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 pb-4 gap-3">
            <div>
                <h2 class="text-sm font-extrabold text-slate-800">Riwayat Kegiatan Anda</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Tanggal: <span class="font-bold text-teal-800">{{ $targetTanggalFormatted }}</span> &bull; Total: <span class="font-bold text-teal-800">{{ count($kegiatanList) }} kegiatan</span>
                </p>
            </div>

            {{-- Filter Tanggal untuk Riwayat --}}
            <div class="flex items-center gap-2">
                <input
                    type="date"
                    wire:model.live="filterTanggal"
                    class="bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-teal-500 shadow-2xs"
                    title="Pilih tanggal riwayat"
                >
                <button
                    type="button"
                    wire:click="setTanggalCepat('today')"
                    class="px-2.5 py-1.5 rounded-xl border text-xs font-bold transition shadow-2xs {{ $targetTanggal === date('Y-m-d') ? 'bg-teal-600 text-white border-teal-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}"
                >
                    Hari Ini
                </button>
                <button
                    type="button"
                    wire:click="setTanggalCepat('yesterday')"
                    class="px-2.5 py-1.5 rounded-xl border text-xs font-bold transition shadow-2xs {{ $targetTanggal === \Carbon\Carbon::yesterday()->toDateString() ? 'bg-teal-600 text-white border-teal-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}"
                >
                    Kemarin
                </button>
            </div>
        </div>

        @if(count($kegiatanList) === 0)
            <div class="py-10 text-center text-slate-400 space-y-2">
                <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center mx-auto text-slate-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <p class="text-xs font-bold text-slate-600">Belum ada kegiatan yang tercatat pada tanggal {{ $targetTanggalFormatted }}</p>
                <p class="text-[11px] text-slate-400">Gunakan formulir di atas untuk mencatat kegiatan pada tanggal tersebut</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-slate-700">
                    <thead class="text-[10px] text-slate-500 uppercase tracking-wider bg-slate-50/80 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-3 font-bold text-center w-10">#</th>
                            <th class="py-3 px-3 font-bold w-24">Waktu</th>
                            <th class="py-3 px-4 font-bold">Rincian Kegiatan</th>
                            <th class="py-3 px-3 font-bold w-36">Tempat</th>
                            <th class="py-3 px-3 font-bold text-center w-20">Foto</th>
                            <th class="py-3 px-3 font-bold text-center w-24">Status</th>
                            <th class="py-3 px-3 font-bold text-center w-16">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($kegiatanList as $index => $item)
                            <tr class="hover:bg-teal-50/30 transition">
                                <td class="py-3 px-3 text-center font-bold text-slate-400">{{ $index + 1 }}</td>
                                <td class="py-3 px-3 font-mono font-bold text-teal-800 whitespace-nowrap">
                                    {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}
                                </td>
                                <td class="py-3 px-4">
                                    <p class="font-semibold text-slate-800 leading-snug">{{ $item->kegiatan }}</p>
                                    <span class="inline-block mt-1 text-[10px] px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">
                                        {{ (int)$item->jenis === 2 ? 'Kegiatan Tambahan' : 'Kegiatan Utama' }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-slate-600 font-medium">
                                    {{ $item->tempat ?: '-' }}
                                </td>
                                <td class="py-3 px-3 text-center">
                                    @if(!empty($item->nama_disave))
                                        <div class="flex justify-center items-center">
                                            <a href="{{ route('media.kegiatan', $item->nama_disave) }}" target="_blank" class="group relative inline-block cursor-pointer" title="Klik untuk memperbesar">
                                                <img
                                                    src="{{ route('media.kegiatan', $item->nama_disave) }}"
                                                    alt="Foto Kegiatan"
                                                    class="w-10 h-10 rounded-lg object-cover border border-slate-200 mx-auto shadow-xs group-hover:scale-125 transition"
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
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    @if((int)$item->verif === 1)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            ✓ Terverifikasi
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            ⏳ Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-center">
                                    @if((int)$item->verif !== 1)
                                        <button
                                            type="button"
                                            wire:click="hapusKegiatan({{ $item->id }})"
                                            wire:confirm="Yakin ingin menghapus kegiatan ini?"
                                            class="text-rose-600 hover:text-rose-800 p-1 rounded-lg hover:bg-rose-50 transition"
                                            title="Hapus"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<script>
function kegiatanApp(csrfToken, hasAbsenHariIni, isAdmin) {
    const getLocalDateStr = (d = new Date()) => {
        const offset = d.getTimezoneOffset() * 60000;
        return new Date(d.getTime() - offset).toISOString().split('T')[0];
    };
    const todayStr = getLocalDateStr();

    return {
        csrfToken: csrfToken,
        hasAbsenHariIni: hasAbsenHariIni,
        isAdmin: isAdmin,
        hasNotAbsen: false,

        form: {
            tanggal: todayStr,
            jam_mulai: '',
            jam_selesai: '',
            tempat: '',
            jenis: '1',
            kegiatan: '',
        },
        fileBlob: null,
        previewUrl: '',
        fileName: '',
        showWebcam: false,
        webcamStream: null,
        facingMode: 'environment',
        switchingCamera: false,
        compressing: false,
        submitting: false,
        resultMessage: '',
        resultSuccess: false,

        initDefaultTimes() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            this.form.jam_selesai = `${h}:${m}`;

            // Default jam mulai 1 jam sebelumnya
            const start = new Date(now.getTime() - 60 * 60 * 1000);
            const sh = String(start.getHours()).padStart(2, '0');
            const sm = String(start.getMinutes()).padStart(2, '0');
            this.form.jam_mulai = `${sh}:${sm}`;
        },

        setFormDateToday() {
            this.form.tanggal = getLocalDateStr();
        },

        setFormDateYesterday() {
            const y = new Date();
            y.setDate(y.getDate() - 1);
            this.form.tanggal = getLocalDateStr(y);
        },

        handleFileChange(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Tampilkan preview instan
            this.previewUrl = URL.createObjectURL(file);
            this.fileName = file.name;
            this.fileBlob = file;

            // Kompresi otomatis foto galeri agar tidak melebihi batas upload PHP/server (10MB -> ~200KB)
            if (file.type && file.type.startsWith('image/')) {
                this.compressing = true;
                const reader = new FileReader();
                reader.onerror = () => {
                    this.compressing = false;
                };
                reader.onload = (e) => {
                    const img = new Image();
                    img.onerror = () => {
                        this.compressing = false;
                    };
                    img.onload = () => {
                        const canvas = document.createElement('canvas');
                        const MAX_DIM = 1280;
                        let w = img.width;
                        let h = img.height;

                        if (w > h) {
                            if (w > MAX_DIM) {
                                h = Math.round((h * MAX_DIM) / w);
                                w = MAX_DIM;
                            }
                        } else {
                            if (h > MAX_DIM) {
                                w = Math.round((w * MAX_DIM) / h);
                                h = MAX_DIM;
                            }
                        }

                        canvas.width = w;
                        canvas.height = h;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, w, h);

                        canvas.toBlob((blob) => {
                            if (blob) {
                                this.fileBlob = blob;
                                this.fileName = 'kegiatan_' + Date.now() + '.jpg';
                            }
                            this.compressing = false;
                        }, 'image/jpeg', 0.82);
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        },

        async startCameraStream() {
            if (this.webcamStream) {
                this.webcamStream.getTracks().forEach(t => t.stop());
                this.webcamStream = null;
            }

            const constraints = {
                video: {
                    facingMode: { ideal: this.facingMode },
                    width: { ideal: 1280 },
                    height: { ideal: 720 }
                },
                audio: false
            };

            try {
                this.webcamStream = await navigator.mediaDevices.getUserMedia(constraints);
            } catch (e) {
                // Fallback jika perangkat tidak mendukung constraint facingMode/resolusi tertentu
                this.webcamStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
            }

            this.$nextTick(() => {
                const video = document.getElementById('kegiatanCamera');
                if (video) {
                    video.srcObject = this.webcamStream;
                }
            });
        },

        async openWebcam() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                alert('Browser tidak mendukung akses kamera.');
                return;
            }

            this.showWebcam = true;
            try {
                await this.startCameraStream();
            } catch (err) {
                alert('Tidak dapat mengakses kamera: ' + err.message);
                this.showWebcam = false;
            }
        },

        async switchCamera() {
            if (this.switchingCamera) return;
            this.switchingCamera = true;
            this.facingMode = this.facingMode === 'environment' ? 'user' : 'environment';
            try {
                await this.startCameraStream();
            } catch (err) {
                // Kembalikan ke mode sebelumnya jika gagal
                this.facingMode = this.facingMode === 'environment' ? 'user' : 'environment';
                alert('Gagal mengganti kamera: ' + err.message);
            } finally {
                this.switchingCamera = false;
            }
        },

        captureWebcam() {
            const video = document.getElementById('kegiatanCamera');
            const canvas = document.getElementById('kegiatanCanvas');
            if (!video || !canvas) return;

            canvas.width = video.videoWidth || 1280;
            canvas.height = video.videoHeight || 720;
            const ctx = canvas.getContext('2d');
            if (this.facingMode === 'user') {
                ctx.save();
                ctx.translate(canvas.width, 0);
                ctx.scale(-1, 1);
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                ctx.restore();
            } else {
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            }

            canvas.toBlob((blob) => {
                this.fileBlob = blob;
                this.fileName = 'kamera_kegiatan.jpg';
                this.previewUrl = URL.createObjectURL(blob);
                this.closeWebcam();
            }, 'image/jpeg', 0.85);
        },

        closeWebcam() {
            if (this.webcamStream) {
                this.webcamStream.getTracks().forEach(t => t.stop());
                this.webcamStream = null;
            }
            this.showWebcam = false;
        },

        clearPhoto() {
            this.fileBlob = null;
            this.previewUrl = '';
            this.fileName = '';
            const fileInput = document.getElementById('fotoKegiatanInput');
            if (fileInput) fileInput.value = '';
        },

        async submitForm() {
            this.hasNotAbsen = false;

            if (!this.form.tanggal) {
                this.resultMessage = 'Tanggal kegiatan wajib dipilih.';
                this.resultSuccess = false;
                return;
            }

            if (!this.form.kegiatan.trim()) {
                this.resultMessage = 'Uraian kegiatan wajib diisi.';
                this.resultSuccess = false;
                return;
            }

            this.submitting = true;
            this.resultMessage = '';

            // Tunggu sebentar jika foto masih dalam proses kompresi
            let waitCount = 0;
            while (this.compressing && waitCount < 30) {
                await new Promise(r => setTimeout(r, 100));
                waitCount++;
            }

            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const activeToken = (csrfMeta && csrfMeta.getAttribute('content')) || this.csrfToken;

            const formData = new FormData();
            formData.append('_token', activeToken);
            formData.append('tanggal', this.form.tanggal);
            formData.append('kegiatan', this.form.kegiatan);
            formData.append('jam_mulai', this.form.jam_mulai);
            formData.append('jam_selesai', this.form.jam_selesai);
            formData.append('tempat', this.form.tempat);
            formData.append('jenis', this.form.jenis);

            if (this.fileBlob) {
                formData.append('foto', this.fileBlob, this.fileName || 'kegiatan.jpg');
            }

            let submitUrl = '{{ route("kegiatan.simpan") }}';
            if (window.location.protocol === 'https:' && submitUrl.startsWith('http://')) {
                submitUrl = submitUrl.replace(/^http:\/\//, 'https://');
            }

            try {
                const resp = await fetch(submitUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': activeToken,
                    },
                    body: formData
                });

                const rawText = await resp.text();
                let data = null;
                try {
                    data = JSON.parse(rawText);
                } catch (_) {
                    data = null;
                }

                if (!data) {
                    this.resultSuccess = false;
                    if (resp.redirected && resp.url && resp.url.includes('/login')) {
                        this.resultMessage = 'Sesi login Anda telah berakhir. Silakan muat ulang halaman dan login kembali.';
                    } else if (resp.status === 419) {
                        this.resultMessage = 'Token keamanan / sesi halaman telah kedaluwarsa (419). Silakan muat ulang (refresh) halaman lalu coba simpan lagi.';
                    } else if (resp.status === 401) {
                        this.resultMessage = 'Sesi login Anda telah berakhir (401). Silakan login kembali.';
                    } else if (resp.status === 413) {
                        this.resultMessage = 'Ukuran foto terlalu besar untuk batas upload server (413). Gunakan foto dengan ukuran lebih kecil.';
                    } else if (resp.status === 403) {
                        this.resultMessage = 'Permintaan ditolak oleh server / firewall (403). Coba ubah teks/foto atau hubungi admin.';
                    } else if (resp.status >= 500) {
                        this.resultMessage = `Terjadi kesalahan pada server (HTTP ${resp.status}). Silakan coba lagi atau hubungi admin.`;
                    } else {
                        this.resultMessage = `Respon server tidak sesuai format (HTTP ${resp.status}). Silakan muat ulang halaman dan coba lagi.`;
                    }
                    console.error('Simpan kegiatan non-JSON response:', resp.status, resp.url, rawText.slice(0, 500));
                    return;
                }

                if (resp.status === 419) {
                    this.resultSuccess = false;
                    this.resultMessage = 'Token keamanan / sesi halaman telah kedaluwarsa (419). Silakan muat ulang (refresh) halaman lalu coba simpan lagi.';
                    return;
                }

                this.resultSuccess = !!data.success;
                this.resultMessage = data.message || (data.errors ? Object.values(data.errors).flat().join(', ') : `Terjadi kesalahan saat menyimpan data (HTTP ${resp.status}).`);
                this.hasNotAbsen = !!data.has_not_absen;

                if (data.success) {
                    this.form.kegiatan = '';
                    this.clearPhoto();
                    setTimeout(() => {
                        window.location.reload();
                    }, 1200);
                }
            } catch (err) {
                console.error('Simpan kegiatan fetch error:', err);
                this.resultSuccess = false;
                this.resultMessage = 'Gagal terhubung ke server (' + (err && err.message ? err.message : 'Network error') + '). Periksa koneksi Anda atau muat ulang halaman.';
            } finally {
                this.submitting = false;
            }
        }
    };
}
</script>
