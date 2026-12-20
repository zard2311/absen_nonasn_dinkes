<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pegawai') && !Schema::hasColumn('pegawai', 'foto')) {
            Schema::table('pegawai', function (Blueprint $table) {
                $table->string('foto', 255)->nullable()->after('email');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pegawai') && Schema::hasColumn('pegawai', 'foto')) {
            Schema::table('pegawai', function (Blueprint $table) {
                $table->dropColumn('foto');
            });
        }
    }
};
