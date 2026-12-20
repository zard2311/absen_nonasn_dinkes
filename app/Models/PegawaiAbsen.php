<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PegawaiAbsen extends Model
{
    protected $table = 'pegawai_absen';
    public $timestamps = false;
    protected $guarded = [];

    // Jika id_pegawai relasi ke tabel pegawai
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id');
    }

    // Jika jnsAbsen relasi ke tabel jenis_absen
    public function jenisAbsen()
    {
        return $this->belongsTo(JenisAbsen::class, 'jnsAbsen', 'id');
    }

    // Relasi ke master jenis_jam_kerja
    public function jamKerja()
    {
        return $this->belongsTo(JenisJamKerja::class, 'id_jam_kerja', 'id');
    }

    // Relasi ke admin/atasan yang melakukan validasi
    public function validator()
    {
        return $this->belongsTo(Pegawai::class, 'validated_by', 'id');
    }

    /**
     * Cek apakah ini absen perjalanan dinas / dinas luar
     */
    public function getIsDinasAttribute(): bool
    {
        return (int)$this->jnsAbsen === 3;
    }

    /**
     * Label status validasi untuk dinas luar
     */
    public function getValidasiLabelAttribute(): string
    {
        if (!$this->is_dinas) {
            return 'WFO';
        }
        return match ($this->status_validasi) {
            'disetujui' => 'Disetujui',
            'ditolak'   => 'Ditolak',
            default     => 'Menunggu Validasi',
        };
    }

    /**
     * Resolusi data master jam kerja / shift lengkap (mendukung record baru via id_jam_kerja & record lama via jnsShift).
     */
    public function getShiftInfoAttribute(): array
    {
        $jamKerja = $this->jamKerja;

        // Jika tidak ada di relasi id_jam_kerja, cari via jnsShift
        if (!$jamKerja && $this->jnsShift) {
            static $shiftCache = [];
            $cacheKey = $this->jnsShift . '_' . ($this->id_lokasi ?? 0);
            if (!array_key_exists($cacheKey, $shiftCache)) {
                // 1. Coba cocokkan jnsShift sebagai ID tabel jenis_jam_kerja (pola data legacy)
                $found = JenisJamKerja::find($this->jnsShift);
                // 2. Jika tidak ada, cocokkan sebagai nilai kolom shift di lokasi yang bersangkutan
                if (!$found && $this->id_lokasi) {
                    $found = JenisJamKerja::where('shift', $this->jnsShift)
                        ->where('id_lokasi', $this->id_lokasi)
                        ->first();
                }
                if (!$found) {
                    $found = JenisJamKerja::where('shift', $this->jnsShift)->first();
                }
                $shiftCache[$cacheKey] = $found;
            }
            $jamKerja = $shiftCache[$cacheKey];
        }

        if ($jamKerja) {
            $nama = $jamKerja->jam_kerja ?: ('Shift ' . ($jamKerja->shift ?? $this->jnsShift));
            $jamMasuk = substr($jamKerja->masuk, 0, 5);
            $jamKeluar = substr($jamKerja->keluar, 0, 5);
            $isLintas = (int)($jamKerja->lintas_hari ?? 0) === 1 || ($jamMasuk > $jamKeluar && $jamKeluar !== '00:00');
            
            // Tentukan style warna berdasarkan nama shift
            $color = 'teal';
            $icon = '☀️';
            $lower = strtolower($nama);
            if (str_contains($lower, 'malam') || str_contains($lower, 'shift 3') || $isLintas) {
                $color = 'purple';
                $icon = '🌙';
            } elseif (str_contains($lower, 'siang') || str_contains($lower, 'shift 2')) {
                $color = 'blue';
                $icon = '🌤️';
            } elseif (str_contains($lower, 'pagi') || str_contains($lower, 'shift 1')) {
                $color = 'amber';
                $icon = '🌅';
            } elseif (str_contains($lower, 'normal')) {
                $color = 'slate';
                $icon = '☀️';
            }

            return [
                'nama'        => $nama,
                'jam_masuk'   => $jamMasuk,
                'jam_keluar'  => $jamKeluar,
                'jam_range'   => "{$jamMasuk} - {$jamKeluar}",
                'is_lintas'   => $isLintas,
                'color'       => $color,
                'icon'        => $icon,
                'shift_num'   => $jamKerja->shift ?? $this->jnsShift,
            ];
        }

        // Fallback default jika tidak ada di database master
        $isNormal = ((int)$this->jnsShift === 1 || empty($this->jnsShift));
        return [
            'nama'        => $isNormal ? 'Normal' : ('Shift ' . $this->jnsShift),
            'jam_masuk'   => $isNormal ? '07:30' : '-',
            'jam_keluar'  => $isNormal ? '16:00' : '-',
            'jam_range'   => $isNormal ? '07:30 - 16:00' : '-',
            'is_lintas'   => false,
            'color'       => $isNormal ? 'slate' : 'amber',
            'icon'        => $isNormal ? '☀️' : '⏱️',
            'shift_num'   => $this->jnsShift ?: 1,
        ];
    }

    /**
     * Parsing atribut perjalanan dinas dari kolom batasan jika ada.
     */
    public function getDinasInfoAttribute(): ?array
    {
        if ((int)$this->jnsAbsen !== 3 || empty($this->batasan) || !str_starts_with($this->batasan, 'PDINAS|')) {
            return null;
        }
        $spt = '-';
        $tujuan = '-';
        foreach (explode('|', $this->batasan) as $part) {
            if (str_starts_with($part, 'SPT:')) $spt = substr($part, 4);
            if (str_starts_with($part, 'Tujuan:')) $tujuan = substr($part, 7);
        }
        return ['spt' => $spt, 'tujuan' => $tujuan];
    }
}