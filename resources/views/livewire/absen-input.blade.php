<div
    x-data="absenApp(@js($lokasi), @js($jenis), '{{ csrf_token() }}', {{ $isAdmin ? 'true' : 'false' }}, {{ $selectedShiftId ?? 'null' }}, @js(auth()->user()->nama ?? auth()->user()->username ?? 'Pegawai'), @js(auth()->user()->nip ?? '-'), {{ $defaultJnsAbsen ?? 1 }}, @js($defaultNomorSpt ?? ''), @js($defaultTujuanDinas ?? ''))"
    x-init="initClock(); initCamera(); getLocation()"
    class="max-w-3xl mx-auto space-y-5"
>
    {{-- ========================================================= --}}
    {{--  1. KAMERA & FORM PRESENSI UTAMA (PALING ATAS)            --}}
    {{-- ========================================================= --}}
    @if($jenis === 'selesai')
        {{-- Pesan Selesai --}}
        <div class="glass rounded-2xl p-8 border border-emerald-200/80 bg-emerald-50/40 text-center space-y-3 shadow-soft">
            <div class="w-16 h-16 rounded-full bg-emerald-100 border border-emerald-200 text-emerald-600 flex items-center justify-center mx-auto shadow-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h3 class="text-lg font-black text-slate-800">Alhamdulillah, Presensi Hari Ini Telah Lengkap!</h3>
            <p class="text-sm text-slate-600 max-w-md mx-auto">Anda sudah mencatat kehadiran Masuk & Pulang untuk hari ini. Jangan lupa menginput rincian kegiatan harian Anda pada menu <strong>Input Kegiatan</strong>.</p>
            <div class="pt-2">
                <a href="{{ route('kegiatan.input') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-md shadow-teal-500/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Lanjut Isi Kegiatan Harian
                </a>
            </div>
        </div>
    @else
        {{-- Card Kamera & Form Presensi --}}
        <div class="glass rounded-2xl border border-slate-200/80 overflow-hidden shadow-soft">
            {{-- Card Header --}}
            <div class="px-4 py-3 sm:px-5 sm:py-3.5 border-b border-slate-100 flex items-center justify-between flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi Presensi:</span>
                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider shadow-xs {{ $jenis === 'masuk' ? 'bg-emerald-600 text-white' : 'bg-orange-500 text-white' }}">
                        {{ $jenis === 'masuk' ? 'Presensi Masuk' : 'Presensi Pulang / Keluar' }}
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    {{-- Waktu Realtime Compact di Header Kamera --}}
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-teal-50 text-teal-800 border border-teal-200/70 font-mono shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span x-text="currentTime">00:00:00 WIB</span>
                    </span>

                    {{-- Status Radius Badge --}}
                    <span
                        class="text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1.5 border shadow-xs"
                        :class="inRange || bypass ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200'"
                    >
                        <span class="w-2 h-2 rounded-full" :class="inRange || bypass ? 'bg-emerald-500' : 'bg-rose-500 animate-pulse'"></span>
                        <span x-text="radiusBadgeText">Mengecek Radius...</span>
                    </span>
                </div>
            </div>

            <div class="p-4 sm:p-5 space-y-4">
                {{-- Mode Uji Coba Khusus Admin --}}
                @if($isAdmin)
                    <div class="p-3 rounded-xl bg-blue-50/70 border border-blue-200 text-blue-900 flex items-center justify-between flex-wrap gap-2 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded bg-blue-600 text-white font-extrabold text-[10px]">ADMIN</span>
                            <span class="font-semibold">Bypass Radius Lokasi untuk Pengujian:</span>
                        </div>
                        <label class="inline-flex items-center gap-2 cursor-pointer font-bold">
                            <input type="checkbox" x-model="bypass" class="rounded text-teal-600 focus:ring-teal-500 w-4 h-4">
                            <span>Aktifkan Bypass Radius</span>
                        </label>
                    </div>
                @endif

                {{-- Pemilihan Tipe Presensi: WFO vs Perjalanan Dinas (P.Dinas) --}}
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-black uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            Tipe Presensi
                        </label>
                        <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-2xs" :class="jnsAbsen === 3 ? 'bg-blue-100 text-blue-800 border border-blue-200' : 'bg-teal-100 text-teal-800 border border-teal-200'">
                            <span x-text="jnsAbsen === 3 ? '✈️ Mode Luar Kantor / P.Dinas' : '🏢 Mode Hadir di Kantor / RS'"></span>
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 p-1 bg-slate-200/60 rounded-xl">
                        <button
                            type="button"
                            @click="setJnsAbsen(1)"
                            class="py-2.5 px-3 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 cursor-pointer"
                            :class="jnsAbsen === 1 ? 'bg-white text-teal-800 shadow-sm font-black' : 'text-slate-600 hover:text-slate-900'"
                        >
                            <span>🏢</span>
                            <span>Hadir di RS / Kantor</span>
                        </button>
                        <button
                            type="button"
                            @click="setJnsAbsen(3)"
                            class="py-2.5 px-3 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 cursor-pointer"
                            :class="jnsAbsen === 3 ? 'bg-white text-blue-700 shadow-sm font-black' : 'text-slate-600 hover:text-slate-900'"
                        >
                            <span>✈️</span>
                            <span>Perjalanan Dinas</span>
                        </button>
                    </div>

                    {{-- Form Tambahan Khusus Perjalanan Dinas (P.Dinas) --}}
                    <div x-show="jnsAbsen === 3" x-transition class="pt-2 border-t border-slate-200 space-y-3">
                        <div class="p-3 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-xs flex items-start gap-2.5 shadow-xs">
                            <span class="text-lg leading-none flex-shrink-0">⚠️</span>
                            <div class="text-[11px] leading-relaxed">
                                <span class="font-black text-amber-950 block">PERHATIAN: SKEMA PERJALANAN DINAS WAJIB APPROVAL ADMIN / ATASAN</span>
                                Mode ini HANYA untuk pegawai yang memiliki Surat Perintah Tugas (SPT) resmi. Presensi ini <strong>TIDAK OTOMATIS DISAHKAN</strong>, melainkan berstatus <strong>"Menunggu Validasi Admin"</strong>. Admin akan memverifikasi nomor SPT, keaslian foto, dan kesesuaian titik GPS Anda. Presensi dinas yang ditolak oleh Admin <strong>tidak dihitung hadir (alfa)</strong>.
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-black uppercase tracking-wider text-slate-700 mb-1">
                                    Nomor SPT (Surat Perintah Tugas) <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    x-model="nomorSpt"
                                    placeholder="Contoh: 094/045/Dinkes/2026"
                                    class="w-full text-xs font-semibold px-3 py-2 bg-white border border-blue-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-xs"
                                >
                            </div>
                            <div>
                                <label class="block text-[11px] font-black uppercase tracking-wider text-slate-700 mb-1">
                                    Lokasi / Tujuan Penugasan <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    x-model="tujuanDinas"
                                    placeholder="Contoh: Kemenkes RI / RSUP Hasan Sadikin"
                                    class="w-full text-xs font-semibold px-3 py-2 bg-white border border-blue-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-xs"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{--  KAMERA SELFIE & TOMBOL AKSI UTAMA (DI ATAS UNTUK MOBILE)  --}}
                {{-- ========================================================= --}}
                <div class="space-y-3">
                    {{-- Kamera Selfie Frame --}}
                    <div class="relative bg-slate-900 rounded-2xl overflow-hidden shadow-inner max-w-md mx-auto aspect-[4/3] flex items-center justify-center">
                        {{-- Live Video Stream --}}
                        <video
                            id="cameraPreview"
                            autoplay
                            playsinline
                            muted
                            class="w-full h-full object-cover transform -scale-x-100"
                            x-show="!photoCaptured && cameraActive"
                        ></video>

                        {{-- Hidden Canvas for Capture --}}
                        <canvas id="photoCanvas" class="hidden"></canvas>

                        {{-- Preview Hasil Foto --}}
                        <img
                            id="photoPreview"
                            src=""
                            alt="Foto Selfie"
                            class="w-full h-full object-cover"
                            x-show="photoCaptured"
                            x-bind:src="photoPreviewSrc"
                        >

                        {{-- Face Silhouette Guide Overlay --}}
                        <div
                            x-show="cameraActive && !photoCaptured"
                            class="absolute inset-0 pointer-events-none flex flex-col items-center justify-center p-4"
                        >
                            <div class="w-40 h-52 sm:w-44 sm:h-56 rounded-[50%] border-2 border-dashed border-white/60 shadow-[0_0_0_9999px_rgba(15,23,42,0.35)]"></div>
                            <span class="text-[11px] font-bold text-white/80 bg-slate-900/60 backdrop-blur-xs px-3 py-1 rounded-full mt-2.5">Posisikan wajah Anda di dalam lingkaran</span>
                        </div>

                        {{-- Error / Disabled Camera State --}}
                        <div
                            x-show="!cameraActive && !photoCaptured"
                            class="absolute inset-0 flex flex-col items-center justify-center gap-3 p-6 text-center bg-slate-900 text-white"
                        >
                            <div class="w-12 h-12 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 mb-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 10l4.553-2.069A1 1 0 0121 8.869v6.262a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="text-xs font-semibold text-slate-300" x-text="cameraError || 'Menghubungkan ke kamera selfie...'"></p>
                            <button
                                type="button"
                                @click="initCamera()"
                                class="px-4 py-2 bg-teal-600 hover:bg-teal-500 text-white text-xs font-bold rounded-xl shadow transition cursor-pointer"
                            >
                                Izinkan / Aktifkan Kamera
                            </button>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="max-w-md mx-auto space-y-2.5">
                        {{-- Tombol Ambil Foto --}}
                        <button
                            type="button"
                            @click="capturePhoto()"
                            x-show="!photoCaptured && cameraActive"
                            class="w-full flex items-center justify-center gap-2.5 py-3.5 px-5 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white font-extrabold text-sm rounded-xl shadow-md shadow-teal-500/25 transition-all duration-150 active:scale-98 cursor-pointer"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Ambil Foto Swafoto (Selfie)
                        </button>

                        {{-- Tombol Ulangi & Simpan Saat Foto Sudah Terambil --}}
                        <div x-show="photoCaptured" class="flex items-center gap-2.5">
                            <button
                                type="button"
                                @click="retakePhoto()"
                                class="flex-1 flex items-center justify-center gap-1.5 py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl border border-slate-200 transition cursor-pointer"
                            >
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Foto Ulang
                            </button>

                            <button
                                type="button"
                                @click="submitAbsen()"
                                :disabled="submitting || (!inRange && !bypass)"
                                class="flex-[2] flex items-center justify-center gap-2 py-3 px-4 text-white font-extrabold text-xs rounded-xl shadow-md transition-all duration-150 active:scale-98 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                                :class="{{ $jenis === 'masuk' ? '\'bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 shadow-emerald-500/25\'' : '\'bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-500 hover:to-teal-400 shadow-teal-500/25\'' }}"
                            >
                                <span x-show="!submitting" class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    Kirim Presensi {{ strtoupper($jenis) }}
                                </span>
                                <span x-show="submitting" class="flex items-center gap-2">
                                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    Menyimpan Presensi...
                                </span>
                            </button>
                        </div>

                        {{-- Peringatan jika di luar radius --}}
                        <div x-show="photoCaptured && !inRange && !bypass" class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold text-center">
                            ⚠️ Tombol kirim dinonaktifkan karena posisi GPS Anda masih di luar radius resmi lokasi kerja (±350 meter).
                        </div>
                    </div>

                    {{-- Alert Notification Inline (validation errors) --}}
                    <div
                        x-show="resultMessage !== '' && !showToast"
                        x-transition
                        class="p-3.5 rounded-xl text-xs font-bold text-center border shadow-sm max-w-md mx-auto"
                        :class="resultSuccess ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-rose-50 text-rose-800 border-rose-200'"
                        x-text="resultMessage"
                    ></div>

                    {{-- ============================================================ --}}
                    {{--  TOAST POPUP NOTIFIKASI ABSENSI (BERHASIL / GAGAL SERVER)   --}}
                    {{-- Muncul di TENGAH LAYAR dengan backdrop overlay               --}}
                    {{-- ============================================================ --}}
                    <div
                        x-show="showToast"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        class="fixed inset-0 z-[9999] flex items-center justify-center px-4"
                        style="display:none; background: rgba(0,0,0,0.55); backdrop-filter: blur(4px);"
                        @click.self="!toastSuccess && (showToast = false)"
                    >
                        {{-- Modal Card --}}
                        <div
                            x-show="showToast"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                            x-transition:leave-end="opacity-0 scale-90 translate-y-4"
                            class="w-full max-w-sm rounded-2xl shadow-2xl overflow-hidden"
                            :class="toastSuccess ? (toastIsDinas ? 'bg-gradient-to-br from-blue-600 via-indigo-600 to-blue-700' : 'bg-gradient-to-br from-emerald-500 to-teal-600') : 'bg-gradient-to-br from-rose-500 to-pink-600'"
                        >
                            {{-- Ikon Besar di Atas --}}
                            <div class="flex flex-col items-center pt-8 pb-4 px-6">
                                <div class="w-20 h-20 rounded-full flex items-center justify-center mb-4 shadow-xl"
                                    :class="toastSuccess ? 'bg-white/25 ring-4 ring-white/40' : 'bg-white/25 ring-4 ring-white/40'"
                                >
                                    <template x-if="toastSuccess && toastIsDinas">
                                        <span class="text-4xl">✈️</span>
                                    </template>
                                    <template x-if="toastSuccess && !toastIsDinas">
                                        <svg class="w-11 h-11 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </template>
                                    <template x-if="!toastSuccess">
                                        <svg class="w-11 h-11 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                        </svg>
                                    </template>
                                </div>
                                <p class="text-white font-black text-xl text-center leading-tight" x-text="toastTitle"></p>
                                <p class="text-white/85 text-sm mt-2 text-center leading-relaxed" x-text="toastMessage"></p>
                            </div>

                            {{-- Detail Info (hanya Sukses) --}}
                            <div x-show="toastSuccess" class="px-5 pb-5">
                                <div class="bg-white/15 rounded-xl px-4 py-3 space-y-2">
                                    <template x-if="toastDetailJam">
                                        <div class="flex items-center gap-2 text-white text-sm">
                                            <svg class="w-4 h-4 text-white/70 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="text-white/80 w-10 flex-shrink-0">Jam</span>
                                            <span class="font-black text-white" x-text="toastDetailJam"></span>
                                        </div>
                                    </template>
                                    <template x-if="toastDetailShift">
                                        <div class="flex items-center gap-2 text-white text-sm">
                                            <svg class="w-4 h-4 text-white/70 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            <span class="text-white/80 w-10 flex-shrink-0">Shift</span>
                                            <span class="font-bold text-white" x-text="toastDetailShift"></span>
                                        </div>
                                    </template>
                                    <template x-if="toastDetailJenis">
                                        <div class="flex items-center gap-2 text-white text-sm">
                                            <svg class="w-4 h-4 text-white/70 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="text-white/80 w-10 flex-shrink-0">Jenis</span>
                                            <span class="font-bold text-white uppercase" x-text="toastDetailJenis"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            {{-- Tombol Tutup (hanya untuk error/gagal) --}}
                            <div x-show="!toastSuccess" class="px-5 pb-5">
                                <button @click="showToast = false"
                                    class="w-full py-2.5 bg-white/20 hover:bg-white/30 text-white font-bold rounded-xl transition text-sm">
                                    Tutup
                                </button>
                            </div>

                            {{-- Progress bar auto-dismiss (sukses) --}}
                            <div x-show="toastSuccess" class="h-1.5 bg-white/20 overflow-hidden">
                                <div class="h-full bg-white/70" style="animation: toast-shrink 2.2s linear forwards;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{--  INFORMASI PENDUKUNG (SHIFT, GPS & KEAMANAN LOKASI)       --}}
                {{-- ========================================================= --}}

                {{-- Modul Smart Shift Detection (Hospital Work Shifts) --}}
                <div class="p-4 rounded-xl bg-gradient-to-r from-teal-50/80 via-emerald-50/50 to-teal-50/80 border border-teal-200/80 space-y-2.5">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                            <span class="text-xs font-extrabold text-teal-900 uppercase tracking-wider flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Skema Shift Rumah Sakit
                            </span>
                        </div>
                        <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300">
                            ⚡ Smart Auto-Detect
                        </span>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-slate-700 flex items-center justify-between">
                            <span>Jadwal Shift Anda:</span>
                            <span class="text-[10px] font-normal text-teal-700">Otomatis dipilih sesuai jam saat ini</span>
                        </label>
                        <select
                            x-model="selectedShiftId"
                            class="w-full text-xs font-extrabold text-slate-800 bg-white border border-teal-300 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-teal-500 focus:outline-none shadow-xs"
                        >
                            @foreach($availableShifts as $s)
                                <option value="{{ $s->id }}">
                                    {{ $s->jam_kerja }} ({{ substr($s->masuk, 0, 5) }} - {{ substr($s->keluar, 0, 5) }} WIB){{ (int)$s->lintas_hari === 1 ? ' [Shift Malam Lintas Hari]' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[10px] text-slate-500 leading-tight">
                            * Sistem otomatis mendeteksi shift kerja terdekat dari jam saat ini. Jika Anda bertugas di shift khusus atau sedang tukar dinas, silakan pilih shift yang sesuai pada pilihan di atas.
                        </p>
                    </div>
                </div>

                {{-- Info Lokasi Kerja & GPS Card --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    {{-- Target Lokasi --}}
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Lokasi Kerja Tujuan</span>
                            <span class="text-[10px] font-bold text-teal-700 bg-teal-50 px-2 py-0.5 rounded border border-teal-200/60">Radius ±350m</span>
                        </div>
                        <p class="text-sm font-extrabold text-slate-800" x-text="lokasi ? lokasi.jenis_lokasi : 'Lokasi Belum Terdaftar'"></p>
                        <p class="text-xs text-slate-500 font-mono" x-show="lokasi">
                            Target: <span x-text="lokasiCenterText"></span>
                        </p>
                    </div>

                    {{-- Posisi GPS Pengguna --}}
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Koordinat GPS Anda</span>
                            <button type="button" @click="getLocation()" class="text-[11px] font-bold text-teal-600 hover:text-teal-700 flex items-center gap-1 cursor-pointer">
                                <svg class="w-3.5 h-3.5" :class="locationLoading ? 'animate-spin' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Segarkan GPS
                            </button>
                        </div>
                        <p class="text-sm font-extrabold text-slate-800 font-mono" x-text="coordText">Menunggu sinyal GPS...</p>
                        <p class="text-xs font-semibold" :class="inRange || bypass ? 'text-emerald-600' : 'text-rose-600'">
                            Jarak ke lokasi: <span x-text="distanceText" class="font-bold"></span>
                        </p>
                    </div>
                </div>

                {{-- Panel Proteksi Keamanan Anti-Fake GPS & Integritas Lokasi --}}
                <div
                    class="p-3.5 rounded-xl border flex items-center justify-between flex-wrap gap-2.5 transition-all shadow-xs"
                    :class="{
                        'bg-emerald-50/90 border-emerald-300 text-emerald-900': securityStatus === 'clean',
                        'bg-amber-50/90 border-amber-300 text-amber-900': securityStatus === 'weak',
                        'bg-rose-50/90 border-rose-300 text-rose-900': securityStatus === 'tampered',
                        'bg-slate-50 border-slate-200 text-slate-700': securityStatus === 'checking'
                    }"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 shadow-xs"
                            :class="{
                                'bg-emerald-200 text-emerald-800 border border-emerald-400': securityStatus === 'clean',
                                'bg-amber-200 text-amber-800 border border-amber-400': securityStatus === 'weak',
                                'bg-rose-200 text-rose-800 border border-rose-400': securityStatus === 'tampered',
                                'bg-slate-200 text-slate-600': securityStatus === 'checking'
                            }"
                        >
                            <template x-if="securityStatus === 'clean'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </template>
                            <template x-if="securityStatus === 'weak'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </template>
                            <template x-if="securityStatus === 'tampered'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            </template>
                            <template x-if="securityStatus === 'checking'">
                                <svg class="w-4 h-4 animate-spin text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            </template>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-black tracking-tight" x-text="securityBadgeTitle">Memeriksa Keaslian Lokasi...</span>
                                <span
                                    class="text-[9px] font-black px-2 py-0.5 rounded-full uppercase tracking-wider"
                                    :class="{
                                        'bg-emerald-200 text-emerald-900 border border-emerald-300': securityStatus === 'clean',
                                        'bg-amber-200 text-amber-900 border border-amber-300': securityStatus === 'weak',
                                        'bg-rose-200 text-rose-900 border border-rose-300': securityStatus === 'tampered',
                                        'bg-slate-200 text-slate-700': securityStatus === 'checking'
                                    }"
                                    x-text="securityStatusText"
                                ></span>
                            </div>
                            <p class="text-[11px] leading-tight mt-0.5" x-text="securityStatusDesc">Menjalankan pengujian sinyal satelit, verifikasi native geolocation, dan proteksi anti-spoofing...</p>
                        </div>
                    </div>
                    <div class="text-[10px] font-bold text-slate-500 flex items-center gap-1.5 bg-white/70 px-2.5 py-1 rounded-lg border border-slate-200/60">
                        <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Watermark GPS Terstempel Permanen di Foto</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ========================================================= --}}
    {{--  2. HEADER BANNER & WAKTU REALTIME                        --}}
    {{-- ========================================================= --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-teal-600 to-emerald-500 text-white flex items-center justify-center shadow-md shadow-teal-500/20 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight">Presensi Kehadiran Harian</h2>
                <p class="text-xs text-slate-500 font-medium">Sistem presensi swafoto, radius GPS &amp; deteksi shift otomatis Rumah Sakit</p>
            </div>
        </div>

        {{-- Live Clock --}}
        <div class="flex items-center gap-2.5 px-4 py-2 rounded-2xl bg-white border border-slate-200/80 shadow-sm self-start sm:self-auto">
            <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Waktu Realtime</p>
                <p class="text-base font-extrabold text-teal-800 font-mono tracking-tight" x-text="currentTime">00:00:00 WIB</p>
            </div>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{--  3. KARTU STATUS PRESENSI HARI INI                        --}}
    {{-- ========================================================= --}}
    <div class="glass rounded-2xl p-5 border border-slate-200/80 shadow-soft">
        <div class="flex items-center justify-between mb-3.5 flex-wrap gap-2">
            <h2 class="text-xs font-bold text-slate-600 uppercase tracking-wider flex items-center gap-2">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Status Presensi Hari Ini: {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </h2>
            @php
                $isMasukDinas = (($statusAbsenHariIni['jns_masuk'] ?? 1) === 3);
                $isKeluarDinas = (($statusAbsenHariIni['jns_keluar'] ?? 1) === 3);
                $hasPendingDinas = ($isMasukDinas && ($statusAbsenHariIni['status_validasi_masuk'] ?? '') === 'menunggu')
                                || ($isKeluarDinas && ($statusAbsenHariIni['status_validasi_keluar'] ?? '') === 'menunggu');
                $hasDitolakDinas = ($isMasukDinas && ($statusAbsenHariIni['status_validasi_masuk'] ?? '') === 'ditolak')
                                || ($isKeluarDinas && ($statusAbsenHariIni['status_validasi_keluar'] ?? '') === 'ditolak');
            @endphp
            @if($hasDitolakDinas)
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-rose-100 text-rose-800 border border-rose-300">
                    ❌ Dinas Ditolak Admin
                </span>
            @elseif($hasPendingDinas)
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-amber-100 text-amber-800 border border-amber-300 animate-pulse">
                    ⏳ Dinas: Menunggu Validasi Admin
                </span>
            @elseif($jenis === 'selesai')
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800">
                    ✓ Lengkap
                </span>
            @elseif($jenis === 'keluar')
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-teal-100 text-teal-800">
                    ⏳ Menunggu Absen Pulang
                </span>
            @else
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-100 text-amber-800">
                    Belum Absen Masuk
                </span>
            @endif
        </div>

        {{-- Banner Notifikasi Status Validasi Dinas --}}
        @if($hasPendingDinas)
            <div class="mb-3.5 p-3.5 rounded-xl bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-300 text-amber-900 text-xs flex items-center gap-3 shadow-xs">
                <span class="text-xl">⏳</span>
                <div>
                    <span class="font-black text-amber-950 block">Presensi Perjalanan Dinas Sedang Menunggu Validasi Admin / Atasan</span>
                    <p class="text-[11px] text-amber-800 mt-0.5">Presensi Anda telah dikirim namun <strong>BELUM SAH</strong> diakui sebagai kehadiran sebelum diverifikasi nomor SPT, kesesuaian titik GPS riil, dan foto selfie oleh Admin.</p>
                </div>
            </div>
        @elseif($hasDitolakDinas)
            <div class="mb-3.5 p-3.5 rounded-xl bg-rose-50 border border-rose-300 text-rose-900 text-xs flex items-center gap-3 shadow-xs">
                <span class="text-xl">❌</span>
                <div>
                    <span class="font-black text-rose-950 block">Presensi Perjalanan Dinas Anda DITOLAK oleh Admin</span>
                    <p class="text-[11px] text-rose-800 mt-0.5">
                        Alasan Penolakan: <strong>{{ $statusAbsenHariIni['catatan_validasi_masuk'] ?: ($statusAbsenHariIni['catatan_validasi_keluar'] ?: 'Tidak sesuai ketentuan penugasan dinas luar') }}</strong>. Kehadiran ini tidak diakui.
                    </p>
                </div>
            </div>
        @endif

        @if($isLintasHari)
            <div class="mb-3.5 p-3 rounded-xl border text-xs flex items-center gap-2.5 {{ $jenis === 'selesai' ? 'bg-emerald-50/80 border-emerald-200 text-emerald-900' : 'bg-purple-50 border-purple-200 text-purple-900' }}">
                <span class="text-base">{{ $jenis === 'selesai' ? '✓' : '🌙' }}</span>
                <div>
                    <span class="font-extrabold">{{ $jenis === 'selesai' ? 'Presensi Shift Malam (Lintas Hari) Selesai' : 'Presensi Pulang Shift Malam (Lintas Hari)' }}</span>
                    <p class="text-[11px] {{ $jenis === 'selesai' ? 'text-emerald-700' : 'text-purple-700' }}">
                        {{ $jenis === 'selesai' ? 'Kehadiran Masuk dan Pulang untuk siklus shift malam kemarin telah lengkap dicatat.' : 'Anda tercatat masuk shift malam pada hari kemarin dan sekarang menyelesaikan kepulangan.' }}
                    </p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            {{-- Box Masuk --}}
            @php
                $isMasukTerlambat = !empty($statusAbsenHariIni['masuk']) && !empty($statusAbsenHariIni['is_terlambat']);
                $hasMasuk = !empty($statusAbsenHariIni['masuk']);
                $valStatusMasuk = $statusAbsenHariIni['status_validasi_masuk'] ?? 'disetujui';
            @endphp
            <div class="flex items-center gap-3.5 p-3.5 rounded-xl border {{ $isMasukTerlambat ? 'bg-rose-50/80 border-rose-300' : ($hasMasuk ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50 border-slate-200') }}">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm shadow-sm flex-shrink-0 {{ $isMasukTerlambat ? 'bg-rose-600 text-white' : ($hasMasuk ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-400') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Presensi Masuk</p>
                        @if($isMasukTerlambat)
                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-rose-100 text-rose-700 border border-rose-300">
                                ⚠️ {{ $statusAbsenHariIni['terlambat_label'] ?? 'Terlambat' }}
                            </span>
                        @elseif($hasMasuk)
                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-200">
                                ✓ Tepat Waktu
                            </span>
                        @endif
                        @if($hasMasuk && ($statusAbsenHariIni['jns_masuk'] ?? 1) === 3)
                            @if($valStatusMasuk === 'menunggu')
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-300" title="Menunggu persetujuan admin">
                                    ⏳ P.Dinas (Menunggu)
                                </span>
                            @elseif($valStatusMasuk === 'ditolak')
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-rose-100 text-rose-800 border border-rose-300" title="{{ $statusAbsenHariIni['catatan_validasi_masuk'] ?? 'Ditolak' }}">
                                    ❌ P.Dinas (Ditolak)
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-blue-100 text-blue-800 border border-blue-200">
                                    ✓ P.Dinas (Disetujui)
                                </span>
                            @endif
                        @endif
                    </div>
                    <p class="text-lg font-black {{ $isMasukTerlambat ? 'text-rose-600 font-mono' : ($hasMasuk ? 'text-emerald-700 font-mono' : 'text-slate-300') }}">
                        {{ $hasMasuk ? $statusAbsenHariIni['masuk'] . ' WIB' : 'Belum Tercatat' }}
                    </p>
                    @if($shiftName)
                        <p class="text-[10px] {{ $isMasukTerlambat ? 'text-rose-600' : 'text-emerald-700' }} font-semibold truncate">{{ $shiftName }}</p>
                    @endif
                    @if(!empty($statusAbsenHariIni['dinas_info_masuk']))
                        <div class="text-[10px] text-blue-700 leading-tight pt-0.5 truncate" title="SPT: {{ $statusAbsenHariIni['dinas_info_masuk']['spt'] }} - {{ $statusAbsenHariIni['dinas_info_masuk']['tujuan'] }}">
                            📍 {{ $statusAbsenHariIni['dinas_info_masuk']['tujuan'] }} (SPT: {{ $statusAbsenHariIni['dinas_info_masuk']['spt'] }})
                        </div>
                    @endif
                </div>
                @if(!empty($statusAbsenHariIni['foto_masuk']))
                    <a href="{{ route('media.absen', $statusAbsenHariIni['foto_masuk']) }}" target="_blank" title="Lihat Foto Selfie Masuk">
                        <img src="{{ route('media.absen', $statusAbsenHariIni['foto_masuk']) }}" class="w-10 h-10 rounded-lg object-cover border {{ $isMasukTerlambat ? 'border-rose-400' : 'border-emerald-300' }} shadow-xs hover:scale-110 transition" alt="Selfie Masuk" onerror="this.onerror=null; this.parentElement.style.display='none';">
                    </a>
                @endif
            </div>

            {{-- Box Keluar --}}
            @php
                $isKeluarCepat = !empty($statusAbsenHariIni['keluar']) && !empty($statusAbsenHariIni['is_pulang_cepat']);
                $hasKeluar = !empty($statusAbsenHariIni['keluar']);
                $valStatusKeluar = $statusAbsenHariIni['status_validasi_keluar'] ?? 'disetujui';
            @endphp
            <div class="flex items-center gap-3.5 p-3.5 rounded-xl border {{ $isKeluarCepat ? 'bg-rose-50/80 border-rose-300' : ($hasKeluar ? 'bg-orange-50/70 border-orange-200' : 'bg-slate-50 border-slate-200') }}">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm shadow-sm flex-shrink-0 {{ $isKeluarCepat ? 'bg-rose-600 text-white' : ($hasKeluar ? 'bg-orange-500 text-white' : 'bg-slate-200 text-slate-400') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Presensi Pulang</p>
                        @if($isKeluarCepat)
                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-rose-100 text-rose-700 border border-rose-300">
                                ⚠️ {{ $statusAbsenHariIni['pulang_cepat_label'] ?? 'Pulang Cepat' }}
                            </span>
                        @elseif($hasKeluar)
                            <span class="px-2 py-0.5 rounded text-[10px] font-black bg-orange-100 text-orange-700 border border-orange-300">
                                ✓ Jam Pulang Resmi
                            </span>
                        @endif
                        @if($hasKeluar && ($statusAbsenHariIni['jns_keluar'] ?? 1) === 3)
                            @if($valStatusKeluar === 'menunggu')
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-300" title="Menunggu persetujuan admin">
                                    ⏳ P.Dinas (Menunggu)
                                </span>
                            @elseif($valStatusKeluar === 'ditolak')
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-rose-100 text-rose-800 border border-rose-300" title="{{ $statusAbsenHariIni['catatan_validasi_keluar'] ?? 'Ditolak' }}">
                                    ❌ P.Dinas (Ditolak)
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-blue-100 text-blue-800 border border-blue-200">
                                    ✓ P.Dinas (Disetujui)
                                </span>
                            @endif
                        @endif
                    </div>
                    <p class="text-lg font-black {{ $isKeluarCepat ? 'text-rose-600 font-mono' : ($hasKeluar ? 'text-orange-600 font-mono' : 'text-slate-300') }}">
                        {{ $hasKeluar ? $statusAbsenHariIni['keluar'] . ' WIB' : 'Belum Tercatat' }}
                    </p>
                    <p class="text-[10px] {{ $isKeluarCepat ? 'text-rose-600 font-semibold' : 'text-slate-400' }}">
                        {{ $isKeluarCepat ? ($statusAbsenHariIni['pulang_cepat_label'] ?? 'Pulang lebih awal') : 'Jam pulang resmi' }}
                    </p>
                    @if(!empty($statusAbsenHariIni['dinas_info_keluar']))
                        <div class="text-[10px] text-blue-700 leading-tight pt-0.5 truncate" title="SPT: {{ $statusAbsenHariIni['dinas_info_keluar']['spt'] }} - {{ $statusAbsenHariIni['dinas_info_keluar']['tujuan'] }}">
                            📍 {{ $statusAbsenHariIni['dinas_info_keluar']['tujuan'] }} (SPT: {{ $statusAbsenHariIni['dinas_info_keluar']['spt'] }})
                        </div>
                    @endif
                </div>
                @if(!empty($statusAbsenHariIni['foto_keluar']))
                    <a href="{{ route('media.absen', $statusAbsenHariIni['foto_keluar']) }}" target="_blank" title="Lihat Foto Selfie Pulang">
                        <img src="{{ route('media.absen', $statusAbsenHariIni['foto_keluar']) }}" class="w-10 h-10 rounded-lg object-cover border {{ $isKeluarCepat ? 'border-rose-400' : 'border-orange-300' }} shadow-xs hover:scale-110 transition" alt="Selfie Pulang" onerror="this.onerror=null; this.parentElement.style.display='none';">
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function absenApp(lokasiData, jenisAbsen, csrfToken, isAdmin, defaultShiftId, pegawaiNama, pegawaiNip, defaultJnsAbsen, defaultNomorSpt, defaultTujuanDinas) {
    return {
        lokasi: lokasiData,
        jenis: jenisAbsen,
        csrfToken: csrfToken,
        isAdmin: isAdmin,
        bypass: false,
        selectedShiftId: defaultShiftId,
        pegawaiNama: pegawaiNama || 'Pegawai',
        pegawaiNip: pegawaiNip || '-',
        jnsAbsen: parseInt(defaultJnsAbsen) || 1,
        nomorSpt: defaultNomorSpt || '',
        tujuanDinas: defaultTujuanDinas || '',

        // Clock & Camera State
        currentTime: '',
        cameraActive: false,
        cameraError: '',
        photoCaptured: false,
        photoBlob: null,
        photoPreviewSrc: '',
        stream: null,

        // GPS & Anti-Spoofing State
        userLat: null,
        userLng: null,
        accuracy: null,
        clientTimestamp: Date.now(),
        isMock: false,
        isTampered: false,
        watchId: null,
        locationLoading: true,
        coordText: 'Menghubungkan GPS...',
        distanceText: 'Menghitung...',
        lokasiCenterText: '',
        inRange: false,
        radiusBadgeText: 'Mengecek GPS...',

        // Security Status UI
        securityStatus: 'checking', // 'checking', 'clean', 'weak', 'tampered'
        securityBadgeTitle: 'Mengecek Keaslian GPS...',
        securityStatusText: 'Mengecek',
        securityStatusDesc: 'Menjalankan verifikasi anti-fake GPS dan validasi sinyal satelit...',

        // Submission
        submitting: false,
        resultMessage: '',
        resultSuccess: false,

        // Toast Popup
        showToast: false,
        toastSuccess: false,
        toastIsDinas: false,
        toastTitle: '',
        toastMessage: '',
        toastDetail: '',
        toastDetailJam: '',
        toastDetailShift: '',
        toastDetailJenis: '',

        setJnsAbsen(val) {
            this.jnsAbsen = parseInt(val);
            this.checkRadius();
        },

        initClock() {
            const updateClock = () => {
                const now = new Date();
                const h = String(now.getHours()).padStart(2, '0');
                const m = String(now.getMinutes()).padStart(2, '0');
                const s = String(now.getSeconds()).padStart(2, '0');
                this.currentTime = `${h}:${m}:${s} WIB`;
            };
            updateClock();
            setInterval(updateClock, 1000);

            if (this.lokasi) {
                const cLat = ((parseFloat(this.lokasi.lat1) + parseFloat(this.lokasi.lat2)) / 2).toFixed(5);
                const cLng = ((parseFloat(this.lokasi.long1) + parseFloat(this.lokasi.long2)) / 2).toFixed(5);
                this.lokasiCenterText = `${cLat}, ${cLng}`;
            }
        },

        initCamera() {
            this.cameraError = '';
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                this.cameraError = 'Browser Anda tidak mendukung akses kamera webcam / video.';
                return;
            }

            navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'user',
                    width: { ideal: 720 },
                    height: { ideal: 720 }
                },
                audio: false
            }).then(stream => {
                this.stream = stream;
                this.cameraActive = true;
                this.$nextTick(() => {
                    const video = document.getElementById('cameraPreview');
                    if (video) {
                        video.srcObject = stream;
                    }
                });
            }).catch(err => {
                this.cameraActive = false;
                this.cameraError = 'Izin kamera belum diberikan atau kamera sedang dipakai aplikasi lain (' + err.message + ').';
            });
        },

        // Verifikasi keaslian fungsi bawaan browser Geolocation API
        checkNativeGeolocation() {
            try {
                if (!navigator.geolocation || !navigator.geolocation.getCurrentPosition) return false;
                const str = Function.prototype.toString.call(navigator.geolocation.getCurrentPosition);
                return /\{\s*\[native code\]\s*\}/.test(str);
            } catch (e) {
                return false;
            }
        },

        // Evaluasi keamanan koordinat dan indikasi pemalsuan (Fake GPS / Mock Location)
        evaluateLocationSecurity(pos) {
            this.clientTimestamp = Date.now();
            this.userLat = pos.coords.latitude;
            this.userLng = pos.coords.longitude;
            this.accuracy = pos.coords.accuracy || 0;

            // 1. Deteksi flag isMock / mocked bawaan Android
            const mockFlag = Boolean(pos.coords.isMock || (pos.coords && pos.coords.mocked));

            // 2. Deteksi manipulasi native Geolocation API oleh ekstensi/script
            const isNative = this.checkNativeGeolocation();
            this.isTampered = !isNative;

            // 3. Deteksi Emulasi Desktop DevTools (User-Agent Mobile tapi tidak ada hardware touch point)
            const isMobileUA = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
            const isTouchDevice = (navigator.maxTouchPoints > 0) || ('ontouchstart' in window);
            const isDevToolsEmulation = isMobileUA && !isTouchDevice;

            // 4. Deteksi anomali akurasi khas Fake GPS (akurasi 0 meter atau exact 1)
            const isZeroAccuracy = (this.accuracy <= 0 || (this.accuracy === 1 && pos.coords.speed === null));

            if (mockFlag || isDevToolsEmulation || isZeroAccuracy) {
                this.isMock = true;
                this.securityStatus = 'tampered';
                this.securityBadgeTitle = 'Terdeteksi Mock Location / Fake GPS';
                this.securityStatusText = 'Manipulasi';
                this.securityStatusDesc = 'Perangkat terdeteksi menggunakan aplikasi pemalsu koordinat. Nonaktifkan Mock Location untuk dapat absen.';
            } else if (this.isTampered) {
                this.securityStatus = 'tampered';
                this.securityBadgeTitle = 'Fungsi Geolocation Termodifikasi';
                this.securityStatusText = 'Tidak Sah';
                this.securityStatusDesc = 'Terdeteksi ekstensi browser atau script yang memodifikasi koordinat browser.';
            } else if (this.accuracy > 120) {
                this.isMock = false;
                this.securityStatus = 'weak';
                this.securityBadgeTitle = `Sinyal GPS Lemah (±${Math.round(this.accuracy)}m)`;
                this.securityStatusText = 'Akurasi Rendah';
                this.securityStatusDesc = 'Sinyal satelit belum terkunci optimal. Dekati jendela atau area terbuka agar akurasi di bawah 100 meter.';
            } else {
                this.isMock = false;
                this.securityStatus = 'clean';
                this.securityBadgeTitle = 'GPS Asli Terverifikasi';
                this.securityStatusText = 'Aman & Valid';
                this.securityStatusDesc = `Akurasi tinggi ±${Math.round(this.accuracy)}m • Mock Location Nonaktif • Geolocation Asli`;
            }

            this.coordText = `${this.userLat.toFixed(6)}, ${this.userLng.toFixed(6)} (±${Math.round(this.accuracy)}m)`;
            this.locationLoading = false;
            this.checkRadius();
        },

        getLocation() {
            this.locationLoading = true;
            this.coordText = 'Mendeteksi titik koordinat...';
            this.securityStatus = 'checking';
            this.securityBadgeTitle = 'Mengecek Integritas GPS...';
            this.securityStatusText = 'Mengecek';
            this.securityStatusDesc = 'Menguji keaslian sinyal dan proteksi anti-spoofing...';

            if (!navigator.geolocation) {
                this.coordText = 'Perangkat tidak mendukung geolokasi GPS.';
                this.locationLoading = false;
                this.securityStatus = 'tampered';
                this.securityBadgeTitle = 'GPS Tidak Didukung';
                this.securityStatusText = 'Error';
                this.securityStatusDesc = 'Perangkat atau browser tidak mendukung fitur Geolocation.';
                return;
            }

            // Pengambilan koordinat awal dengan High Accuracy
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    this.evaluateLocationSecurity(pos);
                },
                (err) => {
                    this.locationLoading = false;
                    this.coordText = 'Gagal mengakses GPS: ' + err.message;
                    this.radiusBadgeText = 'GPS Tidak Terdeteksi';
                    this.distanceText = '-';
                    this.securityStatus = 'weak';
                    this.securityBadgeTitle = 'Gagal Mengakses GPS';
                    this.securityStatusText = 'Izin Ditolak';
                    this.securityStatusDesc = 'Pastikan izin akses lokasi telah diizinkan pada browser Anda.';
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );

            // Langganan pembaruan koordinat secara real-time (Watch Position)
            if (this.watchId !== null) {
                navigator.geolocation.clearWatch(this.watchId);
            }
            try {
                this.watchId = navigator.geolocation.watchPosition(
                    (pos) => {
                        this.evaluateLocationSecurity(pos);
                    },
                    () => {},
                    { enableHighAccuracy: true, maximumAge: 3000 }
                );
            } catch (e) {}
        },

        haversineDistance(lat1, lon1, lat2, lon2) {
            const R = 6371000; // Radius bumi dalam meter
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a =
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c;
        },

        checkRadius() {
            // Jika Perjalanan Dinas, bebas radius kantor / RS
            if (this.jnsAbsen === 3) {
                this.inRange = true;
                this.radiusBadgeText = '✈️ P.Dinas (Bebas Radius)';
                this.distanceText = 'Tugas Luar Kantor';
                return;
            }

            if (!this.lokasi || !this.userLat || !this.userLng) {
                this.radiusBadgeText = 'Lokasi Tidak Lengkap';
                return;
            }

            const lat1 = parseFloat(this.lokasi.lat1);
            const lat2 = parseFloat(this.lokasi.lat2);
            const lon1 = parseFloat(this.lokasi.long1);
            const lon2 = parseFloat(this.lokasi.long2);

            const centerLat = (lat1 + lat2) / 2;
            const centerLng = (lon1 + lon2) / 2;

            const dist = this.haversineDistance(this.userLat, this.userLng, centerLat, centerLng);
            const roundedDist = Math.round(dist);
            this.distanceText = `${roundedDist.toLocaleString('id-ID')} meter`;

            // Bounding box dengan toleransi buffer ~330m (0.003 derajat)
            const latMin = Math.min(lat1, lat2) - 0.003;
            const latMax = Math.max(lat1, lat2) + 0.003;
            const lonMin = Math.min(lon1, lon2) - 0.003;
            const lonMax = Math.max(lon1, lon2) + 0.003;

            const inBox = (this.userLat >= latMin && this.userLat <= latMax && this.userLng >= lonMin && this.userLng <= lonMax);

            // Radius maksimal toleransi 350 meter
            if (inBox || dist <= 350) {
                this.inRange = true;
                this.radiusBadgeText = `✓ Dalam Radius Resmi (${roundedDist}m)`;
            } else {
                this.inRange = false;
                this.radiusBadgeText = `✗ Di Luar Radius (${roundedDist}m)`;
            }
        },

        capturePhoto() {
            const video = document.getElementById('cameraPreview');
            const canvas = document.getElementById('photoCanvas');
            if (!video || !canvas) return;

            const w = video.videoWidth || 640;
            const h = video.videoHeight || 480;
            canvas.width = w;
            canvas.height = h;

            const ctx = canvas.getContext('2d');
            // Cerminkan foto horizontal agar natural sesuai tampilan cermin kamera depan
            ctx.translate(w, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0, w, h);
            ctx.setTransform(1, 0, 0, 1, 0, 0); // Kembalikan ke koordinat normal

            // =========================================================
            //  WATERMARK KEAMANAN PERMANEN (INDELIBLE ANTI-SPOOF STAMP)
            // =========================================================
            const bannerH = Math.max(90, Math.round(h * 0.22));
            const startY = h - bannerH;

            // 1. Background transparan gelap gradasi
            const grad = ctx.createLinearGradient(0, startY, 0, h);
            grad.addColorStop(0, 'rgba(15, 23, 42, 0.0)');
            grad.addColorStop(0.2, 'rgba(15, 23, 42, 0.82)');
            grad.addColorStop(1, 'rgba(15, 23, 42, 0.96)');
            ctx.fillStyle = grad;
            ctx.fillRect(0, startY, w, bannerH);

            // 2. Garis aksen di atas banner (Biru untuk P.Dinas, Hijau Emerald untuk WFO)
            const isDinas = (this.jnsAbsen === 3);
            ctx.strokeStyle = isDinas ? '#3b82f6' : '#10b981';
            ctx.lineWidth = 2.5;
            ctx.beginPath();
            ctx.moveTo(0, startY + (bannerH * 0.22));
            ctx.lineTo(w, startY + (bannerH * 0.22));
            ctx.stroke();

            // 3. Stempel teks anti-manipulasi
            ctx.textAlign = 'left';
            ctx.textBaseline = 'middle';
            const paddingX = Math.round(w * 0.035);
            const fMain = Math.max(12, Math.round(w * 0.027));
            const fSub = Math.max(10, Math.round(w * 0.021));

            const locName = isDinas 
                ? `[P.DINAS] ${this.tujuanDinas ? this.tujuanDinas : 'Luar Wilayah'}` 
                : ((this.lokasi && this.lokasi.jenis_lokasi) ? this.lokasi.jenis_lokasi : 'RS / Kantor');

            const coordsStr = (this.userLat && this.userLng) 
                ? `${this.userLat.toFixed(5)}, ${this.userLng.toFixed(5)} (±${Math.round(this.accuracy || 0)}m)` 
                : 'GPS Unlocked';

            // Baris 1: Lokasi Kerja & Koordinat GPS Terverifikasi
            ctx.font = `bold ${fMain}px sans-serif`;
            ctx.fillStyle = '#ffffff';
            ctx.fillText(`📍 ${locName} • ${coordsStr}`, paddingX, startY + (bannerH * 0.44));

            // Baris 2: Waktu Real-Time & Jenis Presensi & Nomor SPT
            ctx.font = `600 ${fSub}px sans-serif`;
            ctx.fillStyle = isDinas ? '#93c5fd' : '#34d399';
            const nowTimeStr = new Date().toLocaleString('id-ID', { 
                year: 'numeric', month: 'short', day: 'numeric', 
                hour: '2-digit', minute: '2-digit', second: '2-digit' 
            });
            const extraSpt = isDinas && this.nomorSpt ? ` • SPT: ${this.nomorSpt}` : '';
            ctx.fillText(`🕒 ${nowTimeStr} WIB • Presensi ${this.jenis === 'masuk' ? 'MASUK' : 'PULANG'}${extraSpt}`, paddingX, startY + (bannerH * 0.67));

            // Baris 3: Identitas Pegawai & Token Keamanan
            ctx.font = `500 ${fSub}px sans-serif`;
            ctx.fillStyle = '#94a3b8';
            const pegName = this.pegawaiNama || 'Pegawai';
            const pegNip = this.pegawaiNip && this.pegawaiNip !== '-' ? ` [NIP: ${this.pegawaiNip}]` : '';
            ctx.fillText(`👤 ${pegName}${pegNip} • 🔒 SECURE ANTI-FAKE GPS VERIFIED`, paddingX, startY + (bannerH * 0.88));

            canvas.toBlob((blob) => {
                this.photoBlob = blob;
                this.photoPreviewSrc = URL.createObjectURL(blob);
                this.photoCaptured = true;

                // Stop kamera video setelah foto diambil
                if (this.stream) {
                    this.stream.getTracks().forEach(t => t.stop());
                    this.cameraActive = false;
                }
            }, 'image/jpeg', 0.92);
        },

        retakePhoto() {
            this.photoCaptured = false;
            this.photoBlob = null;
            this.photoPreviewSrc = '';
            this.resultMessage = '';
            this.initCamera();
        },

        async submitAbsen() {
            if (!this.photoBlob) {
                this.resultMessage = 'Foto selfie wajib diambil terlebih dahulu.';
                this.resultSuccess = false;
                return;
            }

            if (!this.userLat || !this.userLng) {
                this.resultMessage = 'Lokasi GPS belum terdeteksi. Aktifkan lokasi dan klik Segarkan GPS.';
                this.resultSuccess = false;
                return;
            }

            // Validasi data khusus Perjalanan Dinas
            if (this.jnsAbsen === 3) {
                if (!this.nomorSpt || !this.nomorSpt.trim()) {
                    this.resultMessage = 'Nomor Surat Perintah Tugas (SPT) wajib diisi untuk Perjalanan Dinas.';
                    this.resultSuccess = false;
                    return;
                }
                if (!this.tujuanDinas || !this.tujuanDinas.trim()) {
                    this.resultMessage = 'Lokasi / Tujuan Penugasan wajib diisi untuk Perjalanan Dinas.';
                    this.resultSuccess = false;
                    return;
                }
            }

            // Validasi keamanan di sisi klien sebelum request dikirim
            if (this.securityStatus === 'tampered' && !this.bypass) {
                this.resultMessage = 'Presensi ditolak! Sistem mendeteksi adanya aplikasi Mock Location / Fake GPS atau manipulasi koordinat.';
                this.resultSuccess = false;
                return;
            }

            if (this.accuracy > 150 && !this.bypass) {
                this.resultMessage = `Akurasi sinyal GPS perangkat Anda terlalu lemah (±${Math.round(this.accuracy)}m). Silakan cari tempat terbuka dengan sinyal satelit yang baik.`;
                this.resultSuccess = false;
                return;
            }

            if (!this.inRange && !this.bypass) {
                this.resultMessage = 'Anda berada di luar radius resmi lokasi kerja. Dekati area kantor/RS untuk melakukan presensi.';
                this.resultSuccess = false;
                return;
            }

            this.submitting = true;
            this.resultMessage = '';

            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const activeToken = (csrfMeta && csrfMeta.getAttribute('content')) || this.csrfToken;

            const formData = new FormData();
            formData.append('_token', activeToken);
            formData.append('foto', this.photoBlob, 'selfie.jpg');
            formData.append('lat', this.userLat);
            formData.append('lng', this.userLng);
            formData.append('accuracy', this.accuracy || 0);
            formData.append('client_time', this.clientTimestamp || Date.now());
            formData.append('is_mock', this.isMock ? '1' : '0');
            formData.append('is_tampered', this.isTampered ? '1' : '0');
            formData.append('jns_absen', this.jnsAbsen);

            if (this.jnsAbsen === 3) {
                formData.append('nomor_spt', this.nomorSpt.trim());
                formData.append('tujuan_dinas', this.tujuanDinas.trim());
            }

            if (this.lokasi && this.lokasi.id) {
                formData.append('id_lokasi', this.lokasi.id);
            }
            if (this.selectedShiftId) {
                formData.append('id_jam_kerja', this.selectedShiftId);
            }
            if (this.bypass) {
                formData.append('bypass', '1');
            }

            let submitUrl = '{{ route("absen.store") }}';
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

                if (!data || resp.status === 419) {
                    let errMsg = `Respon server tidak sesuai format (HTTP ${resp.status}). Silakan muat ulang halaman.`;
                    if (resp.redirected && resp.url && resp.url.includes('/login')) {
                        errMsg = 'Sesi login Anda telah berakhir. Silakan login kembali.';
                    } else if (resp.status === 419) {
                        errMsg = 'Token keamanan / sesi kedaluwarsa (419). Silakan muat ulang (refresh) halaman lalu coba lagi.';
                    } else if (resp.status === 413) {
                        errMsg = 'Ukuran foto terlalu besar untuk batas upload server (413).';
                    } else if (resp.status >= 500) {
                        errMsg = `Terjadi kesalahan di server (HTTP ${resp.status}). Silakan coba lagi atau hubungi admin.`;
                    }
                    this.resultSuccess = false;
                    this.resultMessage = errMsg;
                    this.toastSuccess = false;
                    this.toastTitle = '❌ Presensi Gagal';
                    this.toastMessage = errMsg;
                    this.toastDetailJam = '';
                    this.toastDetailShift = '';
                    this.toastDetailJenis = '';
                    this.showToast = true;
                    console.error('Presensi non-JSON response:', resp.status, resp.url, rawText.slice(0, 500));
                    return;
                }

                this.resultSuccess = data.success;
                this.resultMessage = data.message;

                if (data.success) {
                    const jenisLabel = (data.jenis === 'masuk') ? 'MASUK' : 'PULANG';
                    this.toastSuccess = true;
                    if (data.is_dinas) {
                        this.toastIsDinas = true;
                        this.toastTitle = `✈️ Presensi Perjalanan Dinas (${jenisLabel}) Terkirim`;
                        this.toastMessage = 'STATUS: MENUNGGU PERSETUJUAN ADMIN. Presensi Anda telah dikirim dan BELUM SAH sebelum diverifikasi & disetujui oleh Admin/Atasan.';
                        this.toastDetailJam = data.jam ? data.jam + ' WIB' : '';
                        this.toastDetailShift = 'SPT: ' + (data.nomor_spt || '-');
                        this.toastDetailJenis = 'STATUS: MENUNGGU APPROVAL ADMIN';
                        this.showToast = true;
                        setTimeout(() => { this.showToast = false; }, 3200);
                        setTimeout(() => { window.location.reload(); }, 3500);
                    } else {
                        this.toastIsDinas = false;
                        this.toastTitle = `✅ Alhamdulillah! Presensi ${jenisLabel} Berhasil`;
                        this.toastMessage = data.message || 'Presensi tercatat dengan sukses.';
                        this.toastDetailJam = data.jam ? data.jam + ' WIB' : '';
                        this.toastDetailShift = data.shift_name || '';
                        this.toastDetailJenis = data.jenis || '';
                        this.showToast = true;
                        setTimeout(() => { this.showToast = false; }, 2200);
                        setTimeout(() => { window.location.reload(); }, 2500);
                    }
                } else {
                    // Toast error dari server
                    this.toastSuccess = false;
                    this.toastTitle = '❌ Presensi Gagal';
                    this.toastMessage = data.message || 'Terjadi kesalahan saat menyimpan presensi.';
                    this.toastDetailJam = '';
                    this.toastDetailShift = '';
                    this.toastDetailJenis = '';
                    this.showToast = true;
                    // Toast error tidak auto-close, user bisa tutup sendiri
                }
            } catch (err) {
                this.resultSuccess = false;
                this.resultMessage = 'Gagal menghubungi server. Periksa koneksi internet Anda.';
                // Toast error koneksi
                this.toastSuccess = false;
                this.toastTitle = '⚠️ Koneksi Bermasalah';
                this.toastMessage = 'Gagal menghubungi server. Periksa koneksi internet Anda.';
                this.toastDetailJam = '';
                this.toastDetailShift = '';
                this.toastDetailJenis = '';
                this.showToast = true;
            } finally {
                this.submitting = false;
            }
        }
    };
}
</script>

<style>
@keyframes toast-shrink {
    from { width: 100%; }
    to   { width: 0%;   }
}
</style>
