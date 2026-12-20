<?php

namespace App\Http\Controllers;

use App\Models\KegiatanPegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class KegiatanExportController extends Controller
{
    /**
     * Ambil query data kegiatan berdasarkan filter dan hak akses user.
     */
    private function buildQuery(Request $request, &$pegawai = null)
    {
        $user = auth()->user();
        $isSuperAdmin = ($user && $user->isSuperAdmin());
        $isAdminUptd  = ($user && $user->isAdminUptd());
        $isAdmin      = ($user && $user->isAdmin());

        // Tentukan ID pegawai yang dicetak
        if (!$isAdmin) {
            // Pegawai biasa: WAJIB hanya data dirinya sendiri
            $effectiveUserId = $user->id;
        } else {
            $effectiveUserId = $request->query('id_user') ?: $request->query('id_pegawai');
        }

        if ($effectiveUserId) {
            $pegawaiQ = DB::table('pegawai')
                ->leftJoin('jenis_lokasi', 'pegawai.id_lokasi', '=', 'jenis_lokasi.id')
                ->leftJoin('jenis_unitkerja', 'pegawai.ruangan', '=', 'jenis_unitkerja.id')
                ->leftJoin('jenis_jabatan', 'pegawai.jabatan', '=', 'jenis_jabatan.id')
                ->where('pegawai.id', $effectiveUserId)
                ->select(
                    'pegawai.*',
                    'jenis_lokasi.jenis_lokasi as nama_lokasi',
                    'jenis_unitkerja.jenis_unitkerja as nama_unitkerja',
                    'jenis_jabatan.jenis_jabatan as nama_jabatan'
                );

            if ($isAdminUptd) {
                // Admin UPTD hanya boleh cetak data pegawai di lokasinya sendiri
                $pegawaiQ->where('pegawai.id_lokasi', $user->id_lokasi);
            }

            $pegawai = $pegawaiQ->first();

            // Jika Admin UPTD mencoba mengakses ID user dari UPTD/RS lain, batalkan
            if (!$pegawai && $isAdminUptd) {
                abort(403, 'Akses ditolak. Anda hanya berhak mencetak data kegiatan staf di lokasi Anda.');
            }
        }

        $query = KegiatanPegawai::query()
            ->leftJoin('pegawai', 'kegiatan_pegawai.id_user', '=', 'pegawai.id')
            ->select(
                'kegiatan_pegawai.id',
                'kegiatan_pegawai.id_user',
                'kegiatan_pegawai.tanggal',
                'kegiatan_pegawai.jam_mulai',
                'kegiatan_pegawai.jam_selesai',
                'kegiatan_pegawai.kegiatan',
                'kegiatan_pegawai.tempat',
                'kegiatan_pegawai.verif',
                'kegiatan_pegawai.nama_disave',
                'pegawai.nama',
                'pegawai.nip'
            );

        if ($isAdminUptd) {
            $query->where('pegawai.id_lokasi', $user->id_lokasi);
        }

        return $query
            ->when($effectiveUserId, fn($q) => $q->where('kegiatan_pegawai.id_user', $effectiveUserId))
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($sub) use ($request) {
                    $sub->where('pegawai.nama', 'like', '%' . $request->search . '%')
                        ->orWhere('pegawai.nip', 'like', '%' . $request->search . '%')
                        ->orWhere('kegiatan_pegawai.kegiatan', 'like', '%' . $request->search . '%')
                        ->orWhere('kegiatan_pegawai.tempat', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->dari, fn($q) => $q->whereDate('kegiatan_pegawai.tanggal', '>=', $request->dari))
            ->when($request->sampai, fn($q) => $q->whereDate('kegiatan_pegawai.tanggal', '<=', $request->sampai))
            ->when($request->verif !== null && $request->verif !== '', fn($q) => $q->where('kegiatan_pegawai.verif', $request->verif))
            ->orderBy('kegiatan_pegawai.tanggal', 'asc')
            ->orderBy('kegiatan_pegawai.jam_mulai', 'asc')
            ->orderBy('kegiatan_pegawai.id', 'asc')
            ->take(500);
    }

    /**
     * Dapatkan base64 thumbnail gambar berukuran ringan (maks 120px) agar hemat RAM dan cepat saat di-render DomPDF.
     * Mencegah fatal error 500 "Allowed memory size of ... bytes exhausted" di production.
     */
    public static function getThumbnailBase64(?string $filename): ?string
    {
        if (empty($filename)) {
            return null;
        }

        $candidatePaths = [
            storage_path('app/public/kegiatan/' . $filename),
            public_path('storage/kegiatan/' . $filename),
            public_path('upload/' . $filename),
            base_path('../absensi/dinkes_absen/kegiatan/' . $filename),
            'C:/xampp/htdocs/absensi/dinkes_absen/kegiatan/' . $filename,
        ];

        $foundPath = null;
        foreach ($candidatePaths as $p) {
            if (file_exists($p) && is_file($p)) {
                $foundPath = $p;
                break;
            }
        }

        if (!$foundPath) {
            return null;
        }

        try {
            $fileSize = @filesize($foundPath);
            if ($fileSize === false || $fileSize === 0) {
                return null;
            }

            // Jika file sudah sangat kecil (< 30KB), langsung kirim base64
            if ($fileSize <= 30720) {
                $ext = strtolower(pathinfo($foundPath, PATHINFO_EXTENSION));
                $mime = in_array($ext, ['png', 'gif']) ? ('image/' . $ext) : 'image/jpeg';
                return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($foundPath));
            }

            // Jika GD tersedia, ciutkan ke thumbnail 120px untuk mencegah OOM
            if (function_exists('imagecreatefromstring')) {
                $imageContent = file_get_contents($foundPath);
                if (!$imageContent) {
                    return null;
                }

                $srcImg = @imagecreatefromstring($imageContent);
                unset($imageContent); // Segera bebaskan memori string asli

                if (!$srcImg) {
                    return null;
                }

                $width  = imagesx($srcImg);
                $height = imagesy($srcImg);

                $maxDim = 120;
                if ($width > $maxDim || $height > $maxDim) {
                    if ($width > $height) {
                        $newWidth  = $maxDim;
                        $newHeight = (int)round(($height / $width) * $maxDim);
                    } else {
                        $newHeight = $maxDim;
                        $newWidth  = (int)round(($width / $height) * $maxDim);
                    }
                } else {
                    $newWidth  = $width;
                    $newHeight = $height;
                }

                $thumb = imagecreatetruecolor($newWidth, $newHeight);
                imagecopyresampled($thumb, $srcImg, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagedestroy($srcImg); // Bebaskan memori gambar asli resolusi tinggi

                ob_start();
                imagejpeg($thumb, null, 75);
                $thumbData = ob_get_clean();
                imagedestroy($thumb); // Bebaskan memori thumbnail

                return 'data:image/jpeg;base64,' . base64_encode($thumbData);
            }

            // Fallback jika tidak ada library GD tapi ukuran masih < 200KB
            if ($fileSize <= 204800) {
                return 'data:image/jpeg;base64,' . base64_encode(file_get_contents($foundPath));
            }

            return null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Export ke PDF.
     */
    public function pdf(Request $request)
    {
        // Alokasikan batas memori dan waktu eksekusi yang cukup untuk kompilasi PDF
        ini_set('memory_limit', '512M');
        set_time_limit(180);

        // Pastikan direktori fonts storage tersedia agar DomPDF tidak gagal
        $fontDir = storage_path('fonts');
        if (!is_dir($fontDir)) {
            @mkdir($fontDir, 0775, true);
        }

        $pegawai = null;
        $kegiatan = $this->buildQuery($request, $pegawai)->get();

        // Siapkan thumbnail foto untuk setiap kegiatan secara terkompresi
        foreach ($kegiatan as $item) {
            $item->photoSrc = self::getThumbnailBase64($item->nama_disave);
        }

        $baseCount = KegiatanPegawai::query();
        if ($pegawai) {
            $baseCount->where('id_user', $pegawai->id);
        }

        $totalKegiatan = (clone $baseCount)->count();
        $totalVerif    = (clone $baseCount)->where('verif', 1)->count();
        $totalPending  = (clone $baseCount)->where('verif', 0)->count();

        // Load logo
        $logoBase64 = null;
        if (file_exists(public_path('images/logo.png'))) {
            $logoBase64 = base64_encode(file_get_contents(public_path('images/logo.png')));
        }

        $atasanJabatan  = $request->query('atasan_jabatan');
        $atasanNama     = $request->query('atasan_nama');
        $atasanNip      = $request->query('atasan_nip');
        $atasan2Jabatan = $request->query('atasan2_jabatan');
        $atasan2Nama    = $request->query('atasan2_nama');
        $atasan2Nip     = $request->query('atasan2_nip');

        $pdf = Pdf::loadView('exports.kegiatan-pdf', [
            'kegiatan'       => $kegiatan,
            'pegawai'        => $pegawai,
            'totalKegiatan'  => $totalKegiatan,
            'totalVerif'     => $totalVerif,
            'totalPending'   => $totalPending,
            'filterDari'     => $request->dari,
            'filterSampai'   => $request->sampai,
            'search'         => $request->search,
            'logoBase64'     => $logoBase64,
            'atasanJabatan'  => $atasanJabatan,
            'atasanNama'     => $atasanNama,
            'atasanNip'      => $atasanNip,
            'atasan2Jabatan' => $atasan2Jabatan,
            'atasan2Nama'    => $atasan2Nama,
            'atasan2Nip'     => $atasan2Nip,
        ])->setPaper('a4', $pegawai ? 'portrait' : 'landscape');

        $suffix = $pegawai ? '_' . preg_replace('/[^A-Za-z0-9_]/', '_', $pegawai->nama) : '';
        $filename = 'Laporan_Kegiatan' . $suffix . '_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export ke Word (via HTML yang dibuka Word).
     */
    public function word(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(180);

        $pegawai = null;
        $kegiatan = $this->buildQuery($request, $pegawai)->get();

        foreach ($kegiatan as $item) {
            $item->photoSrc = self::getThumbnailBase64($item->nama_disave);
        }

        $baseCount = KegiatanPegawai::query();
        if ($pegawai) {
            $baseCount->where('id_user', $pegawai->id);
        }

        $totalKegiatan = (clone $baseCount)->count();
        $totalVerif    = (clone $baseCount)->where('verif', 1)->count();
        $totalPending  = (clone $baseCount)->where('verif', 0)->count();

        // Load logo
        $logoBase64 = null;
        if (file_exists(public_path('images/logo.png'))) {
            $logoBase64 = base64_encode(file_get_contents(public_path('images/logo.png')));
        }

        $atasanJabatan  = $request->query('atasan_jabatan');
        $atasanNama     = $request->query('atasan_nama');
        $atasanNip      = $request->query('atasan_nip');
        $atasan2Jabatan = $request->query('atasan2_jabatan');
        $atasan2Nama    = $request->query('atasan2_nama');
        $atasan2Nip     = $request->query('atasan2_nip');

        $html = view('exports.kegiatan-pdf', [
            'kegiatan'       => $kegiatan,
            'pegawai'        => $pegawai,
            'totalKegiatan'  => $totalKegiatan,
            'totalVerif'     => $totalVerif,
            'totalPending'   => $totalPending,
            'filterDari'     => $request->dari,
            'filterSampai'   => $request->sampai,
            'search'         => $request->search,
            'logoBase64'     => $logoBase64,
            'atasanJabatan'  => $atasanJabatan,
            'atasanNama'     => $atasanNama,
            'atasanNip'      => $atasanNip,
            'atasan2Jabatan' => $atasan2Jabatan,
            'atasan2Nama'    => $atasan2Nama,
            'atasan2Nip'     => $atasan2Nip,
        ])->render();

        $suffix = $pegawai ? '_' . preg_replace('/[^A-Za-z0-9_]/', '_', $pegawai->nama) : '';
        $filename = 'Laporan_Kegiatan' . $suffix . '_' . now()->format('Ymd_His') . '.doc';

        return response($html)
            ->header('Content-Type', 'application/msword')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"")
            ->header('Pragma', 'no-cache')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0');
    }
}
