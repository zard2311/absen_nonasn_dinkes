<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Drop tabel pengajuan_izin jika ada, lalu cek migrations table
try {
    DB::statement('DROP TABLE IF EXISTS pengajuan_izin');
    echo "Table dropped.\n";

    // Hapus record migration yang gagal
    $deleted = DB::table('migrations')
        ->where('migration', 'like', '%pengajuan_izin%')
        ->delete();
    echo "Migration records deleted: $deleted\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
