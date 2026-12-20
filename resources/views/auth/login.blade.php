<x-layouts.app>
    <x-slot:title>Login</x-slot:title>

    <div class="min-h-screen flex items-stretch -m-6 overflow-hidden">
        
        {{-- Left Branding Panel --}}
        <div class="hidden lg:flex flex-col justify-between w-1/2 bg-gradient-to-br from-teal-800 via-teal-700 to-emerald-700 p-12 relative overflow-hidden">
            {{-- Decorative circles --}}
            <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-teal-600/40 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-24 w-96 h-96 rounded-full bg-emerald-500/30 blur-3xl pointer-events-none"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-72 h-72 rounded-full bg-white/5 blur-2xl pointer-events-none"></div>

            {{-- Top Brand --}}
            <div class="relative z-10">
                <div class="inline-flex items-center gap-3.5 mb-2">
                    <div class="w-16 h-16 rounded-2xl bg-white p-2 border border-white/40 flex items-center justify-center shadow-xl flex-shrink-0">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Haimob Dinkes Jabar" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-white font-extrabold text-3xl tracking-tight leading-tight">Haimob</span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-extrabold uppercase tracking-wider bg-white/20 text-white border border-white/30">Jabar</span>
                        </div>
                        <div class="text-teal-200 text-xs font-semibold tracking-wide">Dinas Kesehatan Provinsi Jawa Barat</div>
                    </div>
                </div>
            </div>

            {{-- Center Content --}}
            <div class="relative z-10 space-y-7">
                <div class="space-y-3">
                    <h2 class="text-4xl font-extrabold text-white leading-tight tracking-tight">
                        Pantau Kehadiran &<br>Kinerja Pegawai
                    </h2>
                    <p class="text-teal-100 text-base leading-relaxed max-w-sm">
                        Platform terpusat untuk manajemen presensi, verifikasi laporan kinerja kegiatan harian, dan kepegawaian Dinas Kesehatan Provinsi Jawa Barat.
                    </p>
                </div>

                {{-- Feature List --}}
                <div class="space-y-3">
                    @foreach([
                        ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'text' => 'Riwayat presensi real-time'],
                        ['icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'text' => 'Verifikasi laporan kegiatan harian'],
                        ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'text' => 'Kelola data 800+ pegawai'],
                    ] as $f)
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-white/15 border border-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
                            <svg class="w-4.5 h-4.5 text-teal-200 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f['icon'] }}"></path>
                            </svg>
                        </div>
                        <span class="text-teal-100 text-sm font-medium">{{ $f['text'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Bottom Footer --}}
            <div class="relative z-10">
                <p class="text-teal-300/80 text-xs font-medium">&copy; {{ date('Y') }} Haimob &bull; Dinas Kesehatan Provinsi Jawa Barat</p>
            </div>
        </div>

        {{-- Right Login Form Panel --}}
        <div class="flex-1 flex flex-col items-center justify-center p-8 bg-gradient-to-br from-slate-50 to-teal-50/40 relative">
            <div class="absolute top-6 left-6 lg:hidden">
                <div class="inline-flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-white p-1 border border-slate-200 shadow-sm flex items-center justify-center">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <span class="font-extrabold text-slate-800 text-base">Haimob <span class="text-teal-600 text-xs font-semibold">Dinkes Jabar</span></span>
                </div>
            </div>

            <div class="w-full max-w-sm">
                {{-- Header --}}
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-24 h-24 rounded-3xl bg-white p-2.5 mb-4 shadow-xl shadow-teal-500/10 border border-slate-200/80 hover:scale-105 transition-transform duration-200">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Haimob Dinkes Jabar" class="w-full h-full object-contain">
                    </div>
                    <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Haimob</h2>
                    <p class="text-xs font-bold text-teal-700 uppercase tracking-wider mt-0.5">Dinas Kesehatan Provinsi Jawa Barat</p>
                    <p class="text-slate-500 text-xs mt-2 font-medium">Silakan masuk menggunakan kredensial akun Anda</p>
                </div>

                {{-- Error Alert --}}
                @if ($errors->any())
                    <div class="mb-6 flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-sm font-semibold shadow-sm">
                        <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Form --}}
                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4.5 h-4.5 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <input
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                required
                                autofocus
                                class="w-full pl-11 pr-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-slate-800 placeholder-slate-400 text-sm shadow-sm transition-all"
                                placeholder="Masukkan username Anda"
                            >
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <input
                                type="password"
                                name="password"
                                required
                                class="w-full pl-11 pr-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-slate-800 placeholder-slate-400 text-sm shadow-sm transition-all"
                                placeholder="Masukkan password Anda"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3.5 px-4 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 text-white font-extrabold rounded-xl shadow-lg shadow-teal-500/30 transition-all hover:scale-[1.02] hover:shadow-teal-500/40 flex items-center justify-center gap-2 text-sm tracking-wide mt-2"
                    >
                        <svg class="w-4.5 h-4.5 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        Masuk ke Dashboard
                    </button>
                </form>

                <p class="text-center text-xs text-slate-400 font-medium mt-8">
                    &copy; {{ date('Y') }} SIMPRESENSI &bull; Dinas Kesehatan
                </p>
            </div>
        </div>
    </div>
</x-layouts.app>
