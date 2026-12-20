<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Composite index: id_user + tanggal + jam_mulai
        // Covers: WHERE id_user=? ORDER BY tanggal ASC, jam_mulai ASC
        // Sangat krusial untuk query utama KegiatanIndex & Export
        $this->addIndexIfNotExists('kegiatan_pegawai', 'idx_kegiatan_user_tgl_jam', ['id_user', 'tanggal', 'jam_mulai']);

        // Index for verif count queries: WHERE id_user=? AND verif=?
        $this->addIndexIfNotExists('kegiatan_pegawai', 'idx_kegiatan_user_verif', ['id_user', 'verif']);

        // Index on pegawai.nama for LIKE search (prefix match)
        $this->addIndexIfNotExists('pegawai', 'idx_pegawai_nama', ['nama']);

        // Index on pegawai.nip for search
        $this->addIndexIfNotExists('pegawai', 'idx_pegawai_nip', ['nip']);
    }

    public function down(): void
    {
        $this->dropIndexIfExists('kegiatan_pegawai', 'idx_kegiatan_user_tgl_jam');
        $this->dropIndexIfExists('kegiatan_pegawai', 'idx_kegiatan_user_verif');
        $this->dropIndexIfExists('pegawai', 'idx_pegawai_nama');
        $this->dropIndexIfExists('pegawai', 'idx_pegawai_nip');
    }

    private function addIndexIfNotExists(string $table, string $indexName, array $columns): void
    {
        $exists = DB::select(
            "SELECT COUNT(1) as cnt FROM information_schema.statistics
             WHERE table_schema = DATABASE()
               AND table_name = ?
               AND index_name = ?",
            [$table, $indexName]
        );

        if ($exists[0]->cnt === 0) {
            Schema::table($table, function (Blueprint $table_bp) use ($columns, $indexName) {
                $table_bp->index($columns, $indexName);
            });
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        $exists = DB::select(
            "SELECT COUNT(1) as cnt FROM information_schema.statistics
             WHERE table_schema = DATABASE()
               AND table_name = ?
               AND index_name = ?",
            [$table, $indexName]
        );

        if ($exists[0]->cnt > 0) {
            Schema::table($table, function (Blueprint $table_bp) use ($indexName) {
                $table_bp->dropIndex($indexName);
            });
        }
    }
};
