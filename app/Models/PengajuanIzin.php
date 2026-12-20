<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanIzin extends Model
{
    protected $table = 'pengajuan_izin';
    protected $guarded = [];

    protected $casts = [
        'tanggal_mulai'  => 'date',
        'tanggal_selesai'=> 'date',
        'approved_at'    => 'datetime',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai', 'id');
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(JenisLokasi::class, 'id_lokasi', 'id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'approved_by', 'id');
    }

    /** Label kategori untuk tampilan */
    public function getLabelKategoriAttribute(): string
    {
        return match($this->kategori) {
            'cuti'             => 'Cuti',
            'izin_sakit'       => 'Izin Sakit',
            'izin_terlambat'   => 'Izin Terlambat',
            'izin_pulang_cepat'=> 'Izin Pulang Cepat',
            default            => ucfirst($this->kategori),
        };
    }

    /** Warna badge status */
    public function getBadgeStatusAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'disetujui' => 'bg-green-100 text-green-800 border-green-200',
            'ditolak'   => 'bg-red-100 text-red-800 border-red-200',
            default     => 'bg-slate-100 text-slate-700',
        };
    }

    /** Ikon kategori (Heroicons path) */
    public function getIkonKategoriAttribute(): string
    {
        return match($this->kategori) {
            'cuti'             => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
            'izin_sakit'       => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
            'izin_terlambat'   => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
            'izin_pulang_cepat'=> 'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1',
            default            => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        };
    }
}
