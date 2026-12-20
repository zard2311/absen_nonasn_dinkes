<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanAbsensiController extends Controller
{
    /**
     * Cetak Laporan Presensi Perorangan (Individu Pegawai).
     */
    public function pdfPegawai(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(180);

        $fontDir = storage_path('fonts');
        if (!is_dir($fontDir)) {
            @mkdir($fontDir, 0775, true);
        }

        $user = auth()->user();
        $isSuperAdmin = ($user && $user->isSuperAdmin());
        $isAdminUptd  = ($user && $user->isAdminUptd());
        $isAdmin      = ($user && $user->isAdmin());

        // Jika bukan admin, WAJIB hanya untuk ID pegawai yang sedang login
        if (!$isAdmin) {
            $idPegawai = $user->id;
        } else {
            $idPegawai = (int)($request->query('id_pegawai') ?: $user->id);
        }

        $dari   = $request->query('dari', date('Y-m-01'));
        $sampai = $request->query('sampai', date('Y-m-t'));

        if (!$idPegawai) {
            abort(404, 'Pegawai belum dipilih.');
        }

        // Ambil data Pegawai lengkap beserta relasi master data
        $pegawaiQ = DB::table('pegawai')
            ->leftJoin('jenis_lokasi', 'pegawai.id_lokasi', '=', 'jenis_lokasi.id')
            ->leftJoin('jenis_unitkerja', 'pegawai.ruangan', '=', 'jenis_unitkerja.id')
            ->leftJoin('jenis_jabatan', 'pegawai.jabatan', '=', 'jenis_jabatan.id')
            ->leftJoin('jenis_jam_kerja', 'pegawai.id_jam_kerja', '=', 'jenis_jam_kerja.id')
            ->leftJoin('jenis_pegawai', 'pegawai.spegawai', '=', 'jenis_pegawai.id')
            ->where('pegawai.id', $idPegawai);

        if ($isAdminUptd) {
            $pegawaiQ->where('pegawai.id_lokasi', $user->id_lokasi);
        }

        $pegawai = $pegawaiQ->select(
                'pegawai.*',
                'jenis_lokasi.jenis_lokasi as nama_lokasi',
                'jenis_unitkerja.jenis_unitkerja as nama_unitkerja',
                'jenis_jabatan.jenis_jabatan as nama_jabatan',
                'jenis_jam_kerja.jam_kerja as nama_jam_kerja',
                'jenis_jam_kerja.masuk as jam_kerja_masuk',
                'jenis_jam_kerja.keluar as jam_kerja_keluar',
                'jenis_pegawai.jenis_pegawai as status_kepegawaian'
            )
            ->first();

        if (!$pegawai) {
            if ($isAdminUptd) {
                abort(403, 'Akses ditolak. Anda hanya berhak mencetak data pegawai di lingkungan UPTD/RS Anda.');
            }
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        // Ambil rekaman absensi pegawai pada rentang tanggal
        $rawAbsensi = DB::table('pegawai_absen')
            ->leftJoin('jenis_lokasi', 'pegawai_absen.id_lokasi', '=', 'jenis_lokasi.id')
            ->where('pegawai_absen.id_pegawai', $idPegawai)
            ->whereBetween('pegawai_absen.tanggal', [$dari, $sampai])
            ->select('pegawai_absen.*', 'jenis_lokasi.jenis_lokasi as nama_lokasi_absen')
            ->orderBy('pegawai_absen.tanggal', 'asc')
            ->orderBy('pegawai_absen.jam', 'asc')
            ->get();

        // Kelompokkan data per tanggal: gabungkan 'masuk' dan 'keluar'
        $grouped = [];
        foreach ($rawAbsensi as $row) {
            $tgl = $row->tanggal;
            if (!isset($grouped[$tgl])) {
                $grouped[$tgl] = [
                    'tanggal'       => $tgl,
                    'hari'          => Carbon::parse($tgl)->translatedFormat('l'),
                    'masuk'         => null,
                    'keluar'        => null,
                    'jam_masuk'     => null,
                    'jam_keluar'    => null,
                    'lokasi_masuk'  => null,
                    'lokasi_keluar' => null,
                    'terlambat'     => false,
                    'durasi'        => null,
                ];
            }

            $isDinas = ((int)($row->jnsAbsen ?? 1) === 3);
            $valStatus = $row->status_validasi ?? 'disetujui';

            if ($row->jenis === 'masuk') {
                if ($grouped[$tgl]['jam_masuk'] === null) {
                    if ($isDinas && $valStatus === 'ditolak') {
                        $grouped[$tgl]['jam_masuk'] = substr($row->jam, 0, 5) . ' (Ditolak)';
                        $grouped[$tgl]['lokasi_masuk'] = '[Dinas Ditolak] ' . ($row->nama_lokasi_absen ?: $row->batasan);
                        $grouped[$tgl]['is_dinas_ditolak'] = true;
                    } elseif ($isDinas && $valStatus === 'menunggu') {
                        $grouped[$tgl]['jam_masuk'] = substr($row->jam, 0, 5) . ' (Menunggu)';
                        $grouped[$tgl]['lokasi_masuk'] = '[Dinas Menunggu] ' . ($row->nama_lokasi_absen ?: $row->batasan);
                        $grouped[$tgl]['is_dinas_pending'] = true;
                    } else {
                        $grouped[$tgl]['jam_masuk'] = substr($row->jam, 0, 5);
                        $grouped[$tgl]['lokasi_masuk'] = $row->nama_lokasi_absen ?: $row->batasan;
                    }
                    
                    // Cek keterlambatan terhadap jam kerja (default 07:30)
                    $targetMasuk = $pegawai->jam_kerja_masuk ? substr($pegawai->jam_kerja_masuk, 0, 5) : '07:30';
                    if (substr($row->jam, 0, 5) > $targetMasuk) {
                        $grouped[$tgl]['terlambat'] = true;
                    }
                }
            } elseif ($row->jenis === 'keluar') {
                // Selalu simpan record keluar terakhir
                if ($isDinas && $valStatus === 'ditolak') {
                    $grouped[$tgl]['jam_keluar'] = substr($row->jam, 0, 5) . ' (Ditolak)';
                    $grouped[$tgl]['lokasi_keluar'] = '[Dinas Ditolak] ' . ($row->nama_lokasi_absen ?: $row->batasan);
                } elseif ($isDinas && $valStatus === 'menunggu') {
                    $grouped[$tgl]['jam_keluar'] = substr($row->jam, 0, 5) . ' (Menunggu)';
                    $grouped[$tgl]['lokasi_keluar'] = '[Dinas Menunggu] ' . ($row->nama_lokasi_absen ?: $row->batasan);
                } else {
                    $grouped[$tgl]['jam_keluar'] = substr($row->jam, 0, 5);
                    $grouped[$tgl]['lokasi_keluar'] = $row->nama_lokasi_absen ?: $row->batasan;
                }
            }
        }

        // Hitung durasi jam kerja untuk tiap hari
        foreach ($grouped as &$item) {
            if ($item['jam_masuk'] && $item['jam_keluar'] && empty($item['is_dinas_ditolak'])) {
                $jm = substr($item['jam_masuk'], 0, 5);
                $jk = substr($item['jam_keluar'], 0, 5);
                $t1 = Carbon::parse($item['tanggal'] . ' ' . $jm);
                $t2 = Carbon::parse($item['tanggal'] . ' ' . $jk);
                if ($t2->greaterThan($t1)) {
                    $diffMins = $t1->diffInMinutes($t2);
                    $hours = intdiv($diffMins, 60);
                    $mins = $diffMins % 60;
                    $item['durasi'] = sprintf('%dj %dm', $hours, $mins);
                }
            }
        }
        unset($item);

        // Ringkasan Statistik
        $totalHariHadir = count(array_filter($grouped, fn($g) => !empty($g['jam_masuk']) && empty($g['is_dinas_ditolak']) && empty($g['is_dinas_pending'])));
        $totalLengkap   = count(array_filter($grouped, fn($g) => !empty($g['jam_masuk']) && !empty($g['jam_keluar']) && empty($g['is_dinas_ditolak']) && empty($g['is_dinas_pending'])));
        $totalTerlambat = count(array_filter($grouped, fn($g) => $g['terlambat']));
        $totalHanyaMasuk = count(array_filter($grouped, fn($g) => !empty($g['jam_masuk']) && empty($g['jam_keluar'])));

        // Load logo as base64 for reliable rendering in DomPDF
        $logoBase64 = null;
        if (file_exists(public_path('images/logo.png'))) {
            $logoBase64 = base64_encode(file_get_contents(public_path('images/logo.png')));
        }

        $pdf = Pdf::loadView('exports.absensi-pegawai-pdf', [
            'pegawai'         => $pegawai,
            'grouped'         => $grouped,
            'dari'            => $dari,
            'sampai'          => $sampai,
            'totalHariHadir'  => $totalHariHadir,
            'totalLengkap'    => $totalLengkap,
            'totalTerlambat'  => $totalTerlambat,
            'totalHanyaMasuk' => $totalHanyaMasuk,
            'logoBase64'      => $logoBase64,
        ])->setPaper('a4', 'portrait');

        $safeNama = preg_replace('/[^A-Za-z0-9_]/', '_', $pegawai->nama);
        $fileName = "Laporan_Presensi_{$safeNama}_{$dari}_{$sampai}.pdf";

        return $pdf->stream($fileName);
    }

    /**
     * Cetak Laporan Presensi Per Lokasi / Tempat Kerja.
     */
    public function pdfLokasi(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(180);

        $fontDir = storage_path('fonts');
        if (!is_dir($fontDir)) {
            @mkdir($fontDir, 0775, true);
        }

        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Akses ditolak. Fitur cetak rekap per lokasi hanya dapat diakses oleh Administrator.');
        }

        if ($user->isAdminUptd()) {
            // Admin UPTD/RS dikunci strictly hanya ke lokasi miliknya
            $idLokasi = (int)$user->id_lokasi;
        } else {
            $idLokasi = (int)($request->query('id_lokasi') ?: 1);
        }

        $dari     = $request->query('dari', date('Y-m-01'));
        $sampai   = $request->query('sampai', date('Y-m-t'));
        $mode     = $request->query('mode', 'rekap'); // 'rekap' | 'detail'

        if (!$idLokasi) {
            abort(404, 'Lokasi kerja belum dipilih.');
        }

        $lokasi = DB::table('jenis_lokasi')->where('id', $idLokasi)->first();
        if (!$lokasi) {
            abort(404, 'Data lokasi kerja tidak ditemukan.');
        }

        // Daftar seluruh pegawai yang terdaftar di lokasi ini
        $pegawaiList = DB::table('pegawai')
            ->leftJoin('jenis_unitkerja', 'pegawai.ruangan', '=', 'jenis_unitkerja.id')
            ->leftJoin('jenis_jabatan', 'pegawai.jabatan', '=', 'jenis_jabatan.id')
            ->where('pegawai.id_lokasi', $idLokasi)
            ->select(
                'pegawai.id',
                'pegawai.nama',
                'pegawai.nip',
                'pegawai.jabatan as id_jabatan',
                'jenis_unitkerja.jenis_unitkerja as nama_unitkerja',
                'jenis_jabatan.jenis_jabatan as nama_jabatan'
            )
            ->orderBy('pegawai.nama', 'asc')
            ->get();

        $pegawaiIds = $pegawaiList->pluck('id')->toArray();

        // Ambil semua data absensi di lokasi ini (baik pegawai terdaftar di lokasi atau presensi tercatat di id_lokasi)
        $absensi = DB::table('pegawai_absen')
            ->whereBetween('pegawai_absen.tanggal', [$dari, $sampai])
            ->where(function ($q) use ($idLokasi, $pegawaiIds) {
                $q->where('pegawai_absen.id_lokasi', $idLokasi);
                if (!empty($pegawaiIds)) {
                    $q->orWhereIn('pegawai_absen.id_pegawai', $pegawaiIds);
                }
            })
            ->select('id_pegawai', 'tanggal', 'jam', 'jenis', 'nama')
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam', 'asc')
            ->get();

        // Hitung agregasi per pegawai
        $rekapPerPegawai = [];
        foreach ($pegawaiList as $p) {
            $rekapPerPegawai[$p->id] = [
                'pegawai'    => $p,
                'total_masuk'=> 0,
                'total_keluar'=> 0,
                'dates'      => [],
            ];
        }

        foreach ($absensi as $absen) {
            $pid = $absen->id_pegawai;
            if (!isset($rekapPerPegawai[$pid])) {
                // Pegawai tamu / belum terdaftar di master pegawai lokasi
                $rekapPerPegawai[$pid] = [
                    'pegawai' => (object)[
                        'id'             => $pid,
                        'nama'           => $absen->nama,
                        'nip'            => '-',
                        'nama_jabatan'   => 'Pegawai',
                        'nama_unitkerja' => '-',
                    ],
                    'total_masuk' => 0,
                    'total_keluar'=> 0,
                    'dates'       => [],
                ];
            }

            $tgl = $absen->tanggal;
            if (!isset($rekapPerPegawai[$pid]['dates'][$tgl])) {
                $rekapPerPegawai[$pid]['dates'][$tgl] = [
                    'masuk' => null,
                    'keluar'=> null,
                ];
            }

            if ($absen->jenis === 'masuk') {
                if ($rekapPerPegawai[$pid]['dates'][$tgl]['masuk'] === null) {
                    $rekapPerPegawai[$pid]['dates'][$tgl]['masuk'] = substr($absen->jam, 0, 5);
                    $rekapPerPegawai[$pid]['total_masuk']++;
                }
            } elseif ($absen->jenis === 'keluar') {
                $rekapPerPegawai[$pid]['dates'][$tgl]['keluar'] = substr($absen->jam, 0, 5);
                $rekapPerPegawai[$pid]['total_keluar']++;
            }
        }

        // Ringkasan Keseluruhan Lokasi
        $totalPegawaiLokasi = count($rekapPerPegawai);
        $totalSemuaHadir    = array_sum(array_column($rekapPerPegawai, 'total_masuk'));
        $totalSemuaPulang   = array_sum(array_column($rekapPerPegawai, 'total_keluar'));

        // Load logo
        $logoBase64 = null;
        if (file_exists(public_path('images/logo.png'))) {
            $logoBase64 = base64_encode(file_get_contents(public_path('images/logo.png')));
        }

        $pdf = Pdf::loadView('exports.absensi-lokasi-pdf', [
            'lokasi'             => $lokasi,
            'rekapPerPegawai'    => $rekapPerPegawai,
            'dari'               => $dari,
            'sampai'             => $sampai,
            'mode'               => $mode,
            'totalPegawaiLokasi' => $totalPegawaiLokasi,
            'totalSemuaHadir'    => $totalSemuaHadir,
            'totalSemuaPulang'   => $totalSemuaPulang,
            'logoBase64'         => $logoBase64,
        ])->setPaper('a4', 'landscape');

        $safeLokasi = preg_replace('/[^A-Za-z0-9_]/', '_', $lokasi->jenis_lokasi);
        $fileName = "Rekap_Presensi_Lokasi_{$safeLokasi}_{$dari}_{$sampai}.pdf";

        return $pdf->stream($fileName);
    }
}

