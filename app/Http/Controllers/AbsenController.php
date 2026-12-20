<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PegawaiAbsen;
use App\Services\ShiftService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AbsenController extends Controller
{
    private function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto'        => 'required|image|max:5120',
            'lat'         => 'required|numeric',
            'lng'         => 'required|numeric',
            'accuracy'    => 'nullable|numeric',
            'client_time' => 'nullable|numeric',
            'is_mock'     => 'nullable',
            'is_tampered' => 'nullable',
            'jns_absen'   => 'nullable|numeric',
            'nomor_spt'   => 'nullable|string|max:100',
            'tujuan_dinas'=> 'nullable|string|max:120',
        ]);

        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Sesi berakhir, silakan login kembali.'], 401);
        }

        $isAdmin = ((int)($user->level ?? 0) === 1);
        $isBypass = $isAdmin && $request->boolean('bypass');
        $jnsAbsen = (int)$request->input('jns_absen', 1);
        $isPerjalananDinas = ($jnsAbsen === 3);
        $nomorSpt = trim((string)$request->input('nomor_spt', ''));
        $tujuanDinas = trim((string)$request->input('tujuan_dinas', ''));

        // Validasi wajib untuk Perjalanan Dinas (P.Dinas)
        if ($isPerjalananDinas) {
            if (empty($nomorSpt) || strlen($nomorSpt) < 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Presensi Perjalanan Dinas wajib mengisi Nomor Surat Perintah Tugas (SPT) resmi yang sah (minimal 3 karakter).',
                ], 422);
            }
            if (empty($tujuanDinas) || strlen($tujuanDinas) < 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lokasi / Tujuan Penugasan Dinas Luar wajib diisi secara jelas (minimal 3 karakter).',
                ], 422);
            }
        }

        // =========================================================
        //  PROTEKSI KEAMANAN ANTI-FAKE GPS & ANTI-MANIPULASI LOKASI
        // =========================================================

        // 1. Deteksi Mock Location / Fake GPS dari perangkat
        $isMock = $request->boolean('is_mock') || $request->input('is_mock') === 'true' || $request->input('is_mock') === '1';
        if ($isMock && !$isBypass) {
            return response()->json([
                'success' => false,
                'message' => 'Presensi ditolak! Sistem mendeteksi adanya aplikasi Mock Location / Fake GPS yang aktif di perangkat Anda. Harap nonaktifkan opsi pengembang / aplikasi pemalsu lokasi.',
            ], 422);
        }

        // 2. Deteksi manipulasi fungsi Geolocation browser (ekstensi browser / script injection)
        $isTampered = $request->boolean('is_tampered') || $request->input('is_tampered') === 'true' || $request->input('is_tampered') === '1';
        if ($isTampered && !$isBypass) {
            return response()->json([
                'success' => false,
                'message' => 'Presensi ditolak! Terdeteksi ekstensi atau modifikasi tidak sah pada fungsi Geolocation browser Anda.',
            ], 422);
        }

        // 3. Validasi Akurasi Sinyal GPS
        $accuracy = (float)($request->input('accuracy', 20));
        if ($accuracy <= 0 && !$isBypass) {
            return response()->json([
                'success' => false,
                'message' => 'Terdeteksi anomali sinyal GPS: Nilai akurasi 0 meter terindikasi injeksi koordinat virtual (Fake GPS). Harap gunakan sinyal GPS asli perangkat.',
            ], 422);
        }

        if ($accuracy > 150 && !$isBypass) {
            $accRounded = round($accuracy);
            return response()->json([
                'success' => false,
                'message' => "Akurasi sinyal GPS perangkat Anda terlalu lemah (±{$accRounded} meter). Untuk mencegah kecurangan, sistem mensyaratkan akurasi di bawah 100 meter. Harap aktifkan mode Akurasi Tinggi (High Accuracy GPS) atau bergeser ke tempat terbuka.",
            ], 422);
        }

        // 4. Validasi Kesegaran Waktu Koordinat (Mencegah replay attack koordinat lama)
        $clientTime = (float)$request->input('client_time', 0);
        if ($clientTime > 0 && !$isBypass) {
            $serverTimeMs = microtime(true) * 1000;
            $diffSeconds = abs($serverTimeMs - $clientTime) / 1000;
            if ($diffSeconds > 120) { // Selisih lebih dari 2 menit
                return response()->json([
                    'success' => false,
                    'message' => 'Waktu koordinat kedaluwarsa atau selisih jam perangkat Anda tidak sinkron dengan server. Silakan segarkan GPS dan pastikan jam diatur otomatis (NTP).',
                ], 422);
            }
        }

        // 5. Impossible Travel / Teleportation Check (Deteksi lompatan koordinat kilat)
        if (!$isBypass) {
            $lastAbsen = PegawaiAbsen::where('id_pegawai', $user->id)
                ->where('tanggal', '>=', Carbon::yesterday()->toDateString())
                ->whereNotNull('lat')
                ->whereNotNull('lng')
                ->orderBy('id', 'desc')
                ->first();

            if ($lastAbsen && $lastAbsen->tanggal && $lastAbsen->jam) {
                try {
                    $lastDateTime = Carbon::parse($lastAbsen->tanggal . ' ' . $lastAbsen->jam);
                    $secondsDiff = abs(Carbon::now()->diffInSeconds($lastDateTime));
                    
                    if ($secondsDiff > 0 && $secondsDiff < 900) { // Terjadi dalam 15 menit terakhir
                        $distFromLast = $this->calculateDistance(
                            (float)$request->lat,
                            (float)$request->lng,
                            (float)$lastAbsen->lat,
                            (float)$lastAbsen->lng
                        );

                        if ($distFromLast > 1500) { // Jarak > 1.5 km
                            $speedKmh = ($distFromLast / 1000) / ($secondsDiff / 3600);
                            if ($speedKmh > 110) { // Kecepatan mustahil (> 110 km/jam)
                                $distKm = number_format($distFromLast / 1000, 1);
                                $minDiff = max(1, round($secondsDiff / 60));
                                return response()->json([
                                    'success' => false,
                                    'message' => "Presensi ditolak! Terdeteksi perpindahan lokasi tidak wajar (Lompatan {$distKm} km dalam {$minDiff} menit). Sistem mencurigai adanya manipulasi titik koordinat GPS.",
                                ], 422);
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    // Ignore date parse issues
                }
            }
        }

        $idLokasi = $user->id_lokasi ?: ($request->input('id_lokasi') ?: 1);

        // Periksa siklus presensi dan deteksi shift (mendukung shift malam lintas hari)
        $cycle = ShiftService::getAttendanceCycle($user->id, $idLokasi);

        if ($cycle['jenis'] === 'selesai') {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah menyelesaikan seluruh presensi masuk dan keluar untuk jadwal shift hari ini.',
            ], 422);
        }

        $jenis = $cycle['jenis']; // 'masuk' atau 'keluar'
        $today = Carbon::today()->toDateString();
        $targetTanggal = $cycle['target_tanggal'] ?? $today;

        // Ambil data shift yang dipilih atau hasil auto-detect
        $selectedShiftId = $request->input('id_jam_kerja');
        $shift = null;
        if ($selectedShiftId) {
            $shift = DB::table('jenis_jam_kerja')->where('id', $selectedShiftId)->first();
        }
        if (!$shift && $cycle['active_shift']) {
            $shift = $cycle['active_shift'];
        }
        if (!$shift) {
            $shift = ShiftService::detectShift($idLokasi, Carbon::now()->format('H:i:s'));
        }

        // Cek lokasi dan radius resmi
        $lokasi = DB::table('jenis_lokasi')->where('id', $idLokasi)->first();
        $batasan = '';
        $secInfo = "acc:" . round($accuracy) . "m|sec:valid";

        if ($isPerjalananDinas) {
            // Perjalanan Dinas: Bebas radius rumah sakit/kantor, tetapi wajib tercatat SPT, tujuan, dan GPS riil
            $batasan = substr("PDINAS|SPT:{$nomorSpt}|Tujuan:{$tujuanDinas}|{$secInfo}", 0, 150);
        } elseif ($lokasi) {
            $batasan = "{$lokasi->lat1}:{$lokasi->long1}:{$lokasi->lat2}:{$lokasi->long2}|{$secInfo}";

            $centerLat = ((float)$lokasi->lat1 + (float)$lokasi->lat2) / 2;
            $centerLng = ((float)$lokasi->long1 + (float)$lokasi->long2) / 2;
            $dist = $this->calculateDistance((float)$request->lat, (float)$request->lng, $centerLat, $centerLng);

            $latMin = min((float)$lokasi->lat1, (float)$lokasi->lat2) - 0.003;
            $latMax = max((float)$lokasi->lat1, (float)$lokasi->lat2) + 0.003;
            $lngMin = min((float)$lokasi->long1, (float)$lokasi->long2) - 0.003;
            $lngMax = max((float)$lokasi->long1, (float)$lokasi->long2) + 0.003;
            $inBox = ($request->lat >= $latMin && $request->lat <= $latMax && $request->lng >= $lngMin && $request->lng <= $lngMax);

            if (!$inBox && $dist > 350 && !$isBypass) {
                $distText = number_format($dist, 0, ',', '.');
                return response()->json([
                    'success' => false,
                    'message' => "Gagal! Anda berada di luar radius resmi {$lokasi->jenis_lokasi} (Jarak Anda: {$distText}m, Maksimal: 350m). Silakan dekati area rumah sakit/kantor atau pilih opsi 'Perjalanan Dinas' jika sedang ditugaskan ke luar.",
                ], 422);
            }
        }

        $shiftName = $shift ? "{$shift->jam_kerja} (" . substr($shift->masuk, 0, 5) . " - " . substr($shift->keluar, 0, 5) . " WIB)" : "Reguler";

        // Proteksi Debounce / Anti-Duplikasi Multi-Click Cepat:
        // Jika ada presensi dengan pegawai, jenis, dan target_tanggal yang sama dalam 60 detik terakhir,
        // kembalikan sukses tanpa membuat baris ganda di database.
        $existingRecent = PegawaiAbsen::where('id_pegawai', $user->id)
            ->where('jenis', $jenis)
            ->where(function ($q) use ($targetTanggal, $today) {
                $q->where('tanggal', $targetTanggal)
                  ->orWhere('tanggal', $today);
            })
            ->orderBy('id', 'desc')
            ->first();

        if ($existingRecent && $existingRecent->jam) {
            $existingDateTime = Carbon::parse($existingRecent->tanggal . ' ' . $existingRecent->jam);
            if (abs(Carbon::now()->diffInSeconds($existingDateTime)) < 60) {
                return response()->json([
                    'success'             => true,
                    'message'             => "Alhamdulillah, Presensi " . strtoupper($jenis) . " [{$shiftName}] Anda sudah tercatat sebelumnya.",
                    'jenis'               => $jenis,
                    'shift_name'          => $shiftName,
                    'jam'                 => $existingRecent->jam,
                    'tanggal'             => Carbon::now()->translatedFormat('l, d F Y'),
                    'is_dinas'            => $isPerjalananDinas,
                    'nomor_spt'           => $nomorSpt,
                    'tujuan_dinas'        => $tujuanDinas,
                    'status_validasi'     => $existingRecent->status_validasi ?? 'disetujui',
                    'is_pending_validasi' => ($existingRecent->status_validasi ?? '') === 'menunggu',
                ]);
            }
        }

        // Upload foto selfie
        $namaFile = md5(microtime() . $user->id . rand(100, 999)) . '.jpg';
        $request->file('foto')->storeAs('absensi', $namaFile, 'public');

        // Simpan ke DB
        PegawaiAbsen::create([
            'id_pegawai'      => $user->id,
            'username'        => $user->username ?? $user->nip ?? (string)$user->id,
            'nama'            => $user->nama ?? '',
            'tanggal'         => $targetTanggal,
            'jam'             => Carbon::now()->format('H:i:s'),
            'lat'             => round($request->lat, 5),
            'lng'             => round($request->lng, 5),
            'jnsShift'        => $shift->shift ?? 1,
            'jnsAbsen'        => $isPerjalananDinas ? 3 : 1,
            'status_validasi' => $isPerjalananDinas ? 'menunggu' : 'disetujui',
            'sessid'          => session()->getId() ?: md5(microtime()),
            'batasan'         => $batasan,
            'nama_disimpan'   => $namaFile,
            'jenis'           => $jenis,
            'jnsUPTD'         => 0,
            'id_jam_kerja'    => $shift->id ?? 1,
            'id_lokasi'       => $idLokasi,
        ]);

        $statusKet = strtoupper($jenis);
        if ($isPerjalananDinas) {
            $msg = "Presensi {$statusKet} Perjalanan Dinas (SPT: {$nomorSpt}) berhasil dikirim! STATUS: MENUNGGU PERSETUJUAN ADMIN. Presensi Anda belum sah dan tidak dihitung hadir sebelum disetujui Admin/Atasan.";
        } else {
            $msg = "Alhamdulillah, Presensi {$statusKet} [{$shiftName}] berhasil dicatat!";
        }

        return response()->json([
            'success'             => true,
            'message'             => $msg,
            'jenis'               => $jenis,
            'shift_name'          => $shiftName,
            'jam'                 => Carbon::now()->format('H:i:s'),
            'tanggal'             => Carbon::now()->translatedFormat('l, d F Y'),
            'is_dinas'            => $isPerjalananDinas,
            'nomor_spt'           => $nomorSpt,
            'tujuan_dinas'        => $tujuanDinas,
            'status_validasi'     => $isPerjalananDinas ? 'menunggu' : 'disetujui',
            'is_pending_validasi' => $isPerjalananDinas,
        ]);
    }
}
