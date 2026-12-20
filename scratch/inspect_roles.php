<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Sample Level 1 (6 users) ===\n";
foreach (\App\Models\Pegawai::where('level', 1)->take(6)->get(['id', 'nama', 'username', 'jabatan']) as $u) {
    echo "ID: $u->id | $u->nama | $u->username | $u->jabatan\n";
}

echo "\n=== Sample Level 2 (6 users) ===\n";
foreach (\App\Models\Pegawai::where('level', 2)->take(6)->get(['id', 'nama', 'username', 'jabatan']) as $u) {
    echo "ID: $u->id | $u->nama | $u->username | $u->jabatan\n";
}

echo "\n=== Sample Level 3 (609 users) ===\n";
foreach (\App\Models\Pegawai::where('level', 3)->take(10)->get(['id', 'nama', 'username', 'jabatan']) as $u) {
    echo "ID: $u->id | $u->nama | $u->username | $u->jabatan\n";
}
