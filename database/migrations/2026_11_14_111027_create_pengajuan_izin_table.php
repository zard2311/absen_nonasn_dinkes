<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_izin', function (Blueprint $table) {
            $table->id(); // bigint unsigned auto_increment

            // Gunakan integer biasa agar cocok dengan tabel pegawai lama (int(11))
            $table->integer('id_pegawai')->unsigned();
            $table->integer('id_lokasi')->unsigned()->nullable();

            // Kategori: cuti | izin_sakit | izin_terlambat | izin_pulang_cepat
            $table->enum('kategori', ['cuti', 'izin_sakit', 'izin_terlambat', 'izin_pulang_cepat']);

            // Khusus cuti: referensi jenis_cuti.id
            $table->integer('id_jenis_cuti')->unsigned()->nullable();

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->time('jam_rencana')->nullable();

            $table->text('alasan');
            $table->string('bukti_dokumen')->nullable();

            // Status: pending | disetujui | ditolak
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->integer('approved_by')->unsigned()->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            // Index saja (tanpa FK constraint karena tabel pegawai pakai tipe lama)
            $table->index('id_pegawai');
            $table->index('id_lokasi');
            $table->index('status');
            $table->index('kategori');
            $table->index('tanggal_mulai');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_izin');
    }
};
