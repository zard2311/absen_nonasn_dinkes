<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pegawai extends Authenticatable
{
    protected $table = 'pegawai';
    protected $primaryKey = 'id';
    public $timestamps = false;

    // Use guarded = [] to allow all fields for simpler legacy compatibility since this is an admin CRUD
    protected $guarded = [];

    protected $hidden = [
        'passwd',
    ];

    public function getAuthPassword()
    {
        return $this->passwd;
    }

    public function lokasi()
    {
        return $this->belongsTo(JenisLokasi::class, 'id_lokasi', 'id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (!empty($this->foto)) {
            return route('media.profil', $this->foto);
        }
        return null;
    }

    /**
     * Tier Akun (Sesuai skema database bawaan):
     * - Level 1: Super Admin (Akses seluruh UPTD, RS, dan faskes se-Jabar)
     * - Level 2: Admin UPTD / Rumah Sakit (Akses data terbatas di lokasi sendiri)
     * - Level 3 / null: Pegawai biasa (Hanya akses data pribadi sendiri)
     */
    public function isSuperAdmin(): bool
    {
        return (int)($this->level ?? 0) === 1;
    }

    public function isAdminUptd(): bool
    {
        return (int)($this->level ?? 0) === 2;
    }

    public function isAdmin(): bool
    {
        return in_array((int)($this->level ?? 0), [1, 2], true);
    }

    public function isPegawai(): bool
    {
        return !$this->isAdmin();
    }

    /**
     * Pegawai di lokasi induk Dinkes Prov Jabar (id_lokasi = 1)
     * diperbolehkan mengisi kegiatan tanpa harus absen masuk terlebih dahulu.
     */
    public function isDinkesProvJabar(): bool
    {
        return (int)($this->id_lokasi ?? 0) === 1;
    }

    public function getRoleTitleAttribute(): string
    {
        if ($this->isSuperAdmin()) {
            return 'Super Administrator';
        }

        if ($this->isAdminUptd()) {
            $namaLokasi = $this->lokasi?->jenis_lokasi ?: 'UPTD / RS';
            return 'Admin ' . $namaLokasi;
        }

        return 'Pegawai';
    }
}