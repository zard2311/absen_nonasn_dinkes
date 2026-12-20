<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisJamKerja extends Model
{
    protected $table = 'jenis_jam_kerja';
    public $timestamps = false;
    protected $guarded = [];

    public function lokasi()
    {
        return $this->belongsTo(JenisLokasi::class, 'id_lokasi', 'id');
    }
}
