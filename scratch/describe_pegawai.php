<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$cols = DB::select("DESCRIBE pegawai");
foreach ($cols as $c) {
    if (in_array($c->Field, ['id', 'nama', 'username', 'level', 'id_lokasi', 'spegawai', 'status', 'jabatan', 'ruangan'])) {
        echo "  $c->Field ($c->Type)\n";
    }
}
