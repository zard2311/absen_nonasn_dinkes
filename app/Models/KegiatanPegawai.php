<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KegiatanPegawai extends Model
{
    protected $table = 'kegiatan_pegawai';
    public $timestamps = false;
    protected $guarded = [];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_user', 'id');
    }
}
