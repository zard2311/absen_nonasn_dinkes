<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KegiatanExportController;
use App\Http\Controllers\LaporanAbsensiController;
use App\Livewire\PegawaiIndex;
use App\Livewire\AbsensiIndex;
use App\Livewire\KegiatanIndex;
use App\Livewire\MasterDataIndex;
use App\Livewire\LaporanAbsensiIndex;
use App\Livewire\AbsenInput;
use App\Livewire\KegiatanInput;
use App\Livewire\IzinInput;
use App\Livewire\IzinIndex;
use App\Livewire\ProfilIndex;
use App\Http\Controllers\AbsenController;
use App\Http\Controllers\KegiatanInputController;
use Carbon\Carbon;

Route::get('/', function () {
    return redirect()->route('login');
});

// =========================================================================
//  MEDIA STREAMING ROUTES (Bebas dari masalah Symlink Broken di Production)
// =========================================================================
Route::get('/media/absen/{filename}', function ($filename) {
    $filename = basename($filename);
    $path = storage_path('app/public/absensi/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path, [
        'Content-Type'  => 'image/jpeg',
        'Cache-Control' => 'public, max-age=604800',
    ]);
})->name('media.absen');

Route::get('/media/kegiatan/{filename}', function ($filename) {
    $filename = basename($filename);
    $path = storage_path('app/public/kegiatan/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path, [
        'Content-Type'  => 'image/jpeg',
        'Cache-Control' => 'public, max-age=604800',
    ]);
})->name('media.kegiatan');

Route::get('/storage/absensi/{filename}', function ($filename) {
    $filename = basename($filename);
    $path = storage_path('app/public/absensi/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path, [
        'Content-Type'  => 'image/jpeg',
        'Cache-Control' => 'public, max-age=604800',
    ]);
});

Route::get('/storage/kegiatan/{filename}', function ($filename) {
    $filename = basename($filename);
    $path = storage_path('app/public/kegiatan/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path, [
        'Content-Type'  => 'image/jpeg',
        'Cache-Control' => 'public, max-age=604800',
    ]);
});

Route::get('/media/izin/{filename}', function ($filename) {
    $filename = basename($filename);
    $path = storage_path('app/public/izin/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path);
})->name('media.izin');

Route::get('/storage/izin/{filename}', function ($filename) {
    $filename = basename($filename);
    $path = storage_path('app/public/izin/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path);
});

Route::get('/media/profil/{filename}', function ($filename) {
    $filename = basename($filename);
    $path = storage_path('app/public/profil/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    $mime = @mime_content_type($path) ?: 'image/jpeg';
    return response()->file($path, [
        'Content-Type'  => $mime,
        'Cache-Control' => 'no-cache, private, must-revalidate',
    ]);
})->name('media.profil');

Route::get('/storage/profil/{filename}', function ($filename) {
    $filename = basename($filename);
    $path = storage_path('app/public/profil/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    $mime = @mime_content_type($path) ?: 'image/jpeg';
    return response()->file($path, [
        'Content-Type'  => $mime,
        'Cache-Control' => 'no-cache, private, must-revalidate',
    ]);
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'doLogin'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $isSuperAdmin = $user->isSuperAdmin();
        $isAdminUptd = $user->isAdminUptd();
        $isAdmin = $user->isAdmin();

        if ($isAdmin) {
            if ($isSuperAdmin) {
                $lokasiLabel = 'Dinkes Prov. Jawa Barat';
                $totalPegawai = \App\Models\Pegawai::count();
                $presensiHariIni = \App\Models\PegawaiAbsen::where('tanggal', today()->toDateString())->count();
                $kegStats = \App\Models\KegiatanPegawai::selectRaw('COUNT(*) as total, SUM(CASE WHEN verif = 0 THEN 1 ELSE 0 END) as pending')->first();
                $totalKegiatan = (int)($kegStats->total ?? 0);
                $kegiatanPending = (int)($kegStats->pending ?? 0);

                $recentAbsensi = \App\Models\PegawaiAbsen::with(['pegawai', 'jenisAbsen'])
                    ->orderBy('id', 'desc')
                    ->take(5)
                    ->get();

                $recentKegiatan = \App\Models\KegiatanPegawai::with('pegawai')
                    ->orderBy('id', 'desc')
                    ->take(5)
                    ->get();
            } else {
                // Admin UPTD / Rumah Sakit: Hanya data di lokasi sendiri
                $idLokasi = $user->id_lokasi;
                $lokasiLabel = $user->lokasi?->jenis_lokasi ?: 'UPTD / RS';

                $totalPegawai = \App\Models\Pegawai::where('id_lokasi', $idLokasi)->count();
                $presensiHariIni = \App\Models\PegawaiAbsen::where('id_lokasi', $idLokasi)
                    ->where('tanggal', today()->toDateString())
                    ->count();
                $kegStats = \App\Models\KegiatanPegawai::join('pegawai', 'kegiatan_pegawai.id_user', '=', 'pegawai.id')
                    ->where('pegawai.id_lokasi', $idLokasi)
                    ->selectRaw('COUNT(*) as total, SUM(CASE WHEN kegiatan_pegawai.verif = 0 THEN 1 ELSE 0 END) as pending')
                    ->first();
                $totalKegiatan = (int)($kegStats->total ?? 0);
                $kegiatanPending = (int)($kegStats->pending ?? 0);

                $recentAbsensi = \App\Models\PegawaiAbsen::where('id_lokasi', $idLokasi)
                    ->with(['pegawai', 'jenisAbsen'])
                    ->orderBy('id', 'desc')
                    ->take(5)
                    ->get();

                $recentKegiatan = \App\Models\KegiatanPegawai::whereHas('pegawai', function ($q) use ($idLokasi) {
                    $q->where('id_lokasi', $idLokasi);
                })
                    ->with('pegawai')
                    ->orderBy('id', 'desc')
                    ->take(5)
                    ->get();
            }

            return view('dashboard', compact(
                'isAdmin',
                'isSuperAdmin',
                'isAdminUptd',
                'lokasiLabel',
                'totalPegawai',
                'presensiHariIni',
                'totalKegiatan',
                'kegiatanPending',
                'recentAbsensi',
                'recentKegiatan'
            ));
        } else {
            // Dashboard Khusus Pegawai (Hanya data pribadi: absen, isi kegiatan, laporan)
            $today = Carbon::today()->toDateString();
            $startOfMonth = Carbon::now()->startOfMonth()->toDateString();

            $cycle = \App\Services\ShiftService::getAttendanceCycle($user->id, $user->id_lokasi);
            $absenMasukHariIni = $cycle['absen_masuk'];
            $absenKeluarHariIni = $cycle['absen_keluar'];
            $activeShift = $cycle['active_shift'];
            $isLintasHari = $cycle['is_lintas_hari'];
            $punctuality = $cycle['punctuality'] ?? null;

            $kegiatanHariIniCount = \App\Models\KegiatanPegawai::where('id_user', $user->id)
                ->where('tanggal', $today)
                ->count();

            $kegiatanBulanIni = \App\Models\KegiatanPegawai::where('id_user', $user->id)
                ->where('tanggal', '>=', $startOfMonth)
                ->count();

            $kegiatanVerifBulanIni = \App\Models\KegiatanPegawai::where('id_user', $user->id)
                ->where('tanggal', '>=', $startOfMonth)
                ->where('verif', 1)
                ->count();

            $myRecentAbsensi = \App\Models\PegawaiAbsen::where('id_pegawai', $user->id)
                ->orderBy('id', 'desc')
                ->take(5)
                ->get();

            $myRecentKegiatan = \App\Models\KegiatanPegawai::where('id_user', $user->id)
                ->orderBy('id', 'desc')
                ->take(5)
                ->get();

            return view('dashboard', compact(
                'isAdmin',
                'absenMasukHariIni',
                'absenKeluarHariIni',
                'activeShift',
                'isLintasHari',
                'kegiatanHariIniCount',
                'kegiatanBulanIni',
                'kegiatanVerifBulanIni',
                'myRecentAbsensi',
                'myRecentKegiatan',
                'punctuality'
            ));
        }
    })->name('dashboard');

    // Menu yang dapat diakses oleh SEMUA pegawai: Absen, Input Kegiatan, Laporan Presensi, Laporan Kegiatan
    Route::get('/absen', AbsenInput::class)->name('absen.input');
    Route::post('/absen', [AbsenController::class, 'store'])->name('absen.store');

    Route::get('/kegiatan/input', KegiatanInput::class)->name('kegiatan.input');
    Route::post('/kegiatan/simpan', [KegiatanInputController::class, 'store'])->name('kegiatan.simpan');

    Route::get('/laporan-absensi', LaporanAbsensiIndex::class)->name('laporan-absensi.index');
    Route::get('/laporan-absensi/pdf/pegawai', [LaporanAbsensiController::class, 'pdfPegawai'])->name('laporan-absensi.pdf.pegawai');
    Route::get('/laporan-absensi/pdf/lokasi', [LaporanAbsensiController::class, 'pdfLokasi'])->name('laporan-absensi.pdf.lokasi');

    Route::get('/kegiatan', KegiatanIndex::class)->name('kegiatan.index');
    Route::get('/kegiatan/export/pdf', [KegiatanExportController::class, 'pdf'])->name('kegiatan.export.pdf');
    Route::get('/kegiatan/export/word', [KegiatanExportController::class, 'word'])->name('kegiatan.export.word');

    // Izin & Cuti — semua pegawai bisa akses (pengajuan mandiri)
    Route::get('/izin-cuti', IzinInput::class)->name('izin.input');

    // Profil Saya — semua pegawai bisa akses untuk edit data kepegawaian & akun
    Route::get('/profil', ProfilIndex::class)->name('profile.index');

    // Halaman khusus Administrator (Super Admin & Admin UPTD/RS)
    Route::middleware(\App\Http\Middleware\EnsureAdmin::class)->group(function () {
        Route::get('/pegawai', PegawaiIndex::class)->name('pegawai.index');
        Route::get('/absensi', AbsensiIndex::class)->name('absensi.index');
        Route::get('/izin-cuti/admin', IzinIndex::class)->name('izin.index');
    });

    // Halaman khusus Super Administrator (Hanya level = 1 yang berhak mengakses master data)
    Route::middleware(\App\Http\Middleware\EnsureSuperAdmin::class)->group(function () {
        Route::get('/master-data', MasterDataIndex::class)->name('master-data.index');
    });

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});
