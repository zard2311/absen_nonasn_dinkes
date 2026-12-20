<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\PegawaiAbsen;
use Carbon\Carbon;

class ShiftService
{
    /**
     * Ambil semua daftar shift / jam kerja yang tersedia untuk suatu lokasi kerja.
     */
    public static function getShiftsForLokasi(?int $idLokasi)
    {
        $idLokasi = $idLokasi ?: 1;

        // Ambil shift spesifik untuk lokasi ini
        $shifts = DB::table('jenis_jam_kerja')
            ->where('id_lokasi', $idLokasi)
            ->orderBy('shift', 'asc')
            ->get();

        // Jika lokasi ini belum memiliki master jam kerja, fallback ke lokasi 1 (Dinkes/Umum)
        if ($shifts->isEmpty()) {
            $shifts = DB::table('jenis_jam_kerja')
                ->where('id_lokasi', 1)
                ->orderBy('shift', 'asc')
                ->get();
        }

        return $shifts;
    }

    /**
     * Hitung selisih waktu sirkular (dalam menit) antara waktu sekarang dengan jam masuk shift.
     * Menggunakan format 24 jam (0 - 1439 menit).
     */
    private static function calculateCircularDifference(string $timeA, string $timeB): int
    {
        $carbonA = Carbon::createFromTimeString($timeA);
        $carbonB = Carbon::createFromTimeString($timeB);

        $minutesA = ($carbonA->hour * 60) + $carbonA->minute;
        $minutesB = ($carbonB->hour * 60) + $carbonB->minute;

        $diff = abs($minutesA - $minutesB);
        return min($diff, 1440 - $diff);
    }

    /**
     * Deteksi otomatis shift terbaik berdasarkan jam presensi saat ini (Smart Auto-Detection dengan Jendela Tugas).
     */
    public static function detectShift(?int $idLokasi, ?string $currentTime = null, ?int $defaultShiftId = null)
    {
        $shifts = self::getShiftsForLokasi($idLokasi);

        if ($shifts->isEmpty()) {
            return null;
        }

        // Jika hanya ada 1 shift di lokasi ini, langsung gunakan shift tersebut
        if ($shifts->count() === 1) {
            return $shifts->first();
        }

        $currentTime = $currentTime ?: Carbon::now()->format('H:i:s');
        $cCarbon = Carbon::createFromTimeString($currentTime);
        $curMinutes = ($cCarbon->hour * 60) + $cCarbon->minute;

        // 1. Prioritaskan shift default pegawai jika berada dalam jam kerja wajar
        if ($defaultShiftId) {
            $defaultShift = $shifts->firstWhere('id', $defaultShiftId);
            if ($defaultShift) {
                $mCarbon = Carbon::createFromTimeString($defaultShift->masuk);
                $kCarbon = Carbon::createFromTimeString($defaultShift->keluar);
                $mMin = ($mCarbon->hour * 60) + $mCarbon->minute;
                $kMin = ($kCarbon->hour * 60) + $kCarbon->minute;
                $isLintas = (int)($defaultShift->lintas_hari ?? 0) === 1;

                if (!$isLintas && $curMinutes >= max(0, $mMin - 90) && $curMinutes <= min(1440, $kMin + 60)) {
                    return $defaultShift;
                }
            }
        }

        // 2. Evaluasi berdasarkan Rentang Jendela Dinas (Duty Window)
        // Setiap shift membuka jendela masuk dari (jam masuk - 90 menit) hingga jam kepulangan resmi shift
        foreach ($shifts as $shift) {
            $mCarbon = Carbon::createFromTimeString($shift->masuk);
            $kCarbon = Carbon::createFromTimeString($shift->keluar);
            $mMin = ($mCarbon->hour * 60) + $mCarbon->minute;
            $kMin = ($kCarbon->hour * 60) + $kCarbon->minute;
            $isLintas = (int)($shift->lintas_hari ?? 0) === 1;

            if (!$isLintas) {
                $startWindow = max(0, $mMin - 90);
                $endWindow = $kMin;
                if ($curMinutes >= $startWindow && $curMinutes <= $endWindow) {
                    return $shift;
                }
            } else {
                // Shift malam lintas hari (contoh: 21:00 - 07:00)
                $startWindow = max(0, $mMin - 90); // 19:30
                if ($curMinutes >= $startWindow || $curMinutes <= $kMin) {
                    return $shift;
                }
            }
        }

        // 3. Fallback: Cari shift dengan jam masuk terdekat
        $bestShift = null;
        $minDiff = 999999;

        foreach ($shifts as $shift) {
            $diff = self::calculateCircularDifference($currentTime, $shift->masuk);
            if ($diff < $minDiff) {
                $minDiff = $diff;
                $bestShift = $shift;
            }
        }

        return $bestShift ?: $shifts->first();
    }

    /**
     * Evaluasi ketepatan waktu: Terlambat Masuk & Pulang Lebih Awal.
     */
    public static function evaluatePunctuality(?string $jamMasuk, ?string $jamKeluar, $shift): array
    {
        $result = [
            'is_terlambat'        => false,
            'terlambat_menit'     => 0,
            'terlambat_label'     => null,
            'is_pulang_cepat'     => false,
            'pulang_cepat_menit'  => 0,
            'pulang_cepat_label'  => null,
        ];

        if (!$shift) {
            return $result;
        }

        $shiftMasuk = substr($shift->masuk, 0, 5);
        $shiftKeluar = substr($shift->keluar, 0, 5);
        $isLintasHari = (bool)((int)($shift->lintas_hari ?? 0) === 1);

        // 1. Evaluasi Masuk
        if ($jamMasuk) {
            $masuk = substr($jamMasuk, 0, 5);
            // Terlambat jika jam masuk aktual lebih besar dari jam masuk resmi shift
            if ($masuk > $shiftMasuk) {
                $t1 = Carbon::createFromTimeString($shiftMasuk);
                $t2 = Carbon::createFromTimeString($masuk);
                $diffMin = $t1->diffInMinutes($t2);
                if ($diffMin > 0) {
                    $result['is_terlambat'] = true;
                    $result['terlambat_menit'] = $diffMin;
                    $jam = floor($diffMin / 60);
                    $menit = $diffMin % 60;
                    $durStr = ($jam > 0 ? "{$jam}j " : "") . "{$menit}m";
                    $result['terlambat_label'] = "Terlambat {$durStr}";
                }
            }
        }

        // 2. Evaluasi Pulang / Keluar
        if ($jamKeluar) {
            $keluar = substr($jamKeluar, 0, 5);
            // Pulang lebih awal jika jam keluar aktual lebih kecil dari jam keluar resmi shift
            if (!$isLintasHari) {
                if ($keluar < $shiftKeluar) {
                    $t1 = Carbon::createFromTimeString($keluar);
                    $t2 = Carbon::createFromTimeString($shiftKeluar);
                    $diffMin = $t1->diffInMinutes($t2);
                    if ($diffMin > 0) {
                        $result['is_pulang_cepat'] = true;
                        $result['pulang_cepat_menit'] = $diffMin;
                        $jam = floor($diffMin / 60);
                        $menit = $diffMin % 60;
                        $durStr = ($jam > 0 ? "{$jam}j " : "") . "{$menit}m";
                        $result['pulang_cepat_label'] = "Pulang Cepat {$durStr}";
                    }
                }
            } else {
                // Untuk shift malam lintas hari, kepulangan pagi sebelum jam keluar resmi
                if ($keluar < $shiftKeluar) {
                    $t1 = Carbon::createFromTimeString($keluar);
                    $t2 = Carbon::createFromTimeString($shiftKeluar);
                    $diffMin = $t1->diffInMinutes($t2);
                    if ($diffMin > 0) {
                        $result['is_pulang_cepat'] = true;
                        $result['pulang_cepat_menit'] = $diffMin;
                        $jam = floor($diffMin / 60);
                        $menit = $diffMin % 60;
                        $durStr = ($jam > 0 ? "{$jam}j " : "") . "{$menit}m";
                        $result['pulang_cepat_label'] = "Pulang Cepat {$durStr}";
                    }
                }
            }
        }

        return $result;
    }

    /**
     * Periksa status presensi aktif pegawai (termasuk deteksi shift malam lintas hari dan evaluasi keterlambatan).
     */
    public static function getAttendanceCycle(int $idPegawai, ?int $idLokasi = null): array
    {
        $today = Carbon::today()->toDateString();
        $yesterday = Carbon::yesterday()->toDateString();
        $now = Carbon::now();

        // Ambil default shift pegawai jika ada
        $pegawai = DB::table('pegawai')->where('id', $idPegawai)->select('id_lokasi', 'id_jam_kerja')->first();
        $idLokasi = $idLokasi ?: ($pegawai?->id_lokasi ?: 1);
        $defaultShiftId = $pegawai?->id_jam_kerja ?: null;

        // 1. Cek apakah kemarin ada absen masuk shift malam (lintas_hari = 1)
        $absenMalamKemarin = PegawaiAbsen::where('id_pegawai', $idPegawai)
            ->where('tanggal', $yesterday)
            ->where('jenis', 'masuk')
            ->orderBy('id', 'desc')
            ->first();

        if ($absenMalamKemarin) {
            // Cek apakah shiftnya lintas hari
            $shiftKemarin = DB::table('jenis_jam_kerja')->where('id', $absenMalamKemarin->id_jam_kerja)->first();
            $isLintasHari = ($shiftKemarin && (int)$shiftKemarin->lintas_hari === 1);

            if ($isLintasHari) {
                // Cek apakah sudah pernah absen keluar untuk siklus shift malam kemarin:
                // 1. Tersimpan dengan tanggal kemarin (id > absen masuk kemarin)
                // 2. ATAU tersimpan dengan tanggal hari ini
                $keluarMalam = PegawaiAbsen::where('id_pegawai', $idPegawai)
                    ->where('jenis', 'keluar')
                    ->where(function ($q) use ($yesterday, $today, $absenMalamKemarin) {
                        $q->where(function ($sub) use ($yesterday, $absenMalamKemarin) {
                            $sub->where('tanggal', $yesterday)
                                ->where('id', '>', $absenMalamKemarin->id);
                        })->orWhere('tanggal', $today);
                    })
                    ->where(function ($q) use ($absenMalamKemarin) {
                        $q->where('id_jam_kerja', $absenMalamKemarin->id_jam_kerja)
                          ->orWhere('jnsShift', $absenMalamKemarin->jnsShift);
                    })
                    ->orderBy('id', 'desc')
                    ->first();

                // Cek apakah hari ini sudah ada absen masuk baru (misal jadwal baru masuk sore/malam)
                $absenMasukHariIni = PegawaiAbsen::where('id_pegawai', $idPegawai)
                    ->where('tanggal', $today)
                    ->where('jenis', 'masuk')
                    ->where(function($q) {
                        $q->where('jnsAbsen', '!=', 3)
                          ->orWhere('status_validasi', '!=', 'ditolak');
                    })
                    ->orderBy('id', 'desc')
                    ->first();

                // Kasus 1A: Sudah absen keluar untuk shift malam kemarin
                if ($keluarMalam) {
                    // Jika hari ini belum ada absen masuk baru dan sekarang masih waktu istirahat pasca-malam (< jam 15:00):
                    // Status siklus adalah 'selesai' (Lengkap), sehingga kartu menampilkan presensi lengkap
                    // dan TIDAK menampilkan tombol keluar berulang kali!
                    if (!$absenMasukHariIni && $now->hour < 15) {
                        $punctuality = self::evaluatePunctuality($absenMalamKemarin->jam, $keluarMalam->jam, $shiftKemarin);
                        return [
                            'jenis'             => 'selesai',
                            'is_lintas_hari'    => true,
                            'active_shift'      => $shiftKemarin,
                            'absen_masuk'       => $absenMalamKemarin,
                            'absen_keluar'      => $keluarMalam,
                            'target_tanggal'    => $yesterday,
                            'punctuality'       => $punctuality,
                        ];
                    }
                } else {
                    // Kasus 1B: Belum absen keluar untuk shift malam kemarin
                    // Berikan toleransi fleksibel kepulangan hingga jam 15:00 sore (selama belum absen masuk hari ini)
                    if (!$absenMasukHariIni && $now->hour < 15) {
                        $punctuality = self::evaluatePunctuality($absenMalamKemarin->jam, null, $shiftKemarin);
                        return [
                            'jenis'             => 'keluar',
                            'is_lintas_hari'    => true,
                            'active_shift'      => $shiftKemarin,
                            'absen_masuk'       => $absenMalamKemarin,
                            'absen_keluar'      => null,
                            'target_tanggal'    => $yesterday,
                            'punctuality'       => $punctuality,
                        ];
                    }
                }
            }
        }

        // 2. Siklus hari ini (abaikan presensi dinas yang berstatus Ditolak Admin)
        $absenMasukHariIni = PegawaiAbsen::where('id_pegawai', $idPegawai)
            ->where('tanggal', $today)
            ->where('jenis', 'masuk')
            ->where(function($q) {
                $q->where('jnsAbsen', '!=', 3)
                  ->orWhere('status_validasi', '!=', 'ditolak');
            })
            ->orderBy('id', 'desc')
            ->first();

        // Absen keluar hari ini hanya dipasangkan jika terjadi setelah absen masuk hari ini
        $absenKeluarHariIni = null;
        if ($absenMasukHariIni) {
            $absenKeluarHariIni = PegawaiAbsen::where('id_pegawai', $idPegawai)
                ->where('tanggal', $today)
                ->where('jenis', 'keluar')
                ->where('id', '>', $absenMasukHariIni->id)
                ->where(function($q) {
                    $q->where('jnsAbsen', '!=', 3)
                      ->orWhere('status_validasi', '!=', 'ditolak');
                })
                ->orderBy('id', 'desc')
                ->first();
        }

        $detectedShift = self::detectShift($idLokasi, $now->format('H:i:s'), $defaultShiftId);

        if ($absenMasukHariIni && !$absenKeluarHariIni) {
            $shiftAktif = DB::table('jenis_jam_kerja')->where('id', $absenMasukHariIni->id_jam_kerja)->first() ?: $detectedShift;
            $punctuality = self::evaluatePunctuality($absenMasukHariIni->jam, null, $shiftAktif);
            return [
                'jenis'             => 'keluar',
                'is_lintas_hari'    => false,
                'active_shift'      => $shiftAktif,
                'absen_masuk'       => $absenMasukHariIni,
                'absen_keluar'      => null,
                'target_tanggal'    => $today,
                'punctuality'       => $punctuality,
            ];
        }

        if ($absenMasukHariIni && $absenKeluarHariIni) {
            $shiftAktif = DB::table('jenis_jam_kerja')->where('id', $absenMasukHariIni->id_jam_kerja)->first() ?: $detectedShift;
            $punctuality = self::evaluatePunctuality($absenMasukHariIni->jam, $absenKeluarHariIni->jam, $shiftAktif);
            return [
                'jenis'             => 'selesai',
                'is_lintas_hari'    => false,
                'active_shift'      => $shiftAktif,
                'absen_masuk'       => $absenMasukHariIni,
                'absen_keluar'      => $absenKeluarHariIni,
                'target_tanggal'    => $today,
                'punctuality'       => $punctuality,
            ];
        }

        return [
            'jenis'             => 'masuk',
            'is_lintas_hari'    => false,
            'active_shift'      => $detectedShift,
            'absen_masuk'       => null,
            'absen_keluar'      => null,
            'target_tanggal'    => $today,
            'punctuality'       => [
                'is_terlambat'        => false,
                'terlambat_menit'     => 0,
                'terlambat_label'     => null,
                'is_pulang_cepat'     => false,
                'pulang_cepat_menit'  => 0,
                'pulang_cepat_label'  => null,
            ],
        ];
    }
}
