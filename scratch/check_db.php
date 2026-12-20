<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "jenis_cuti:\n" . json_encode(DB::table('jenis_cuti')->get(), JSON_PRETTY_PRINT) . "\n\n";
echo "jenis_pengajuan_cuti:\n" . json_encode(DB::table('jenis_pengajuan_cuti')->get(), JSON_PRETTY_PRINT) . "\n\n";
echo "jenis_absen:\n" . json_encode(DB::table('jenis_absen')->get(), JSON_PRETTY_PRINT) . "\n\n";
