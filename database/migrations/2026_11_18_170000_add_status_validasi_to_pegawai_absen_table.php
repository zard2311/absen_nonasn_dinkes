<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pegawai_absen', function (Blueprint $table) {
            if (!Schema::hasColumn('pegawai_absen', 'status_validasi')) {
                $table->string('status_validasi', 20)->default('disetujui')->after('batasan');
            }
            if (!Schema::hasColumn('pegawai_absen', 'catatan_validasi')) {
                $table->string('catatan_validasi', 255)->nullable()->after('status_validasi');
            }
            if (!Schema::hasColumn('pegawai_absen', 'validated_by')) {
                $table->unsignedBigInteger('validated_by')->nullable()->after('catatan_validasi');
            }
            if (!Schema::hasColumn('pegawai_absen', 'validated_at')) {
                $table->dateTime('validated_at')->nullable()->after('validated_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pegawai_absen', function (Blueprint $table) {
            $cols = ['status_validasi', 'catatan_validasi', 'validated_by', 'validated_at'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('pegawai_absen', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
