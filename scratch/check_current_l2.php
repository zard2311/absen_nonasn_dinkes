<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$user2 = \App\Models\Pegawai::where('level', 2)->get(['id', 'nama', 'username', 'level']);
echo "Current Level 2 users:\n";
foreach ($user2 as $u) {
    echo "ID: $u->id | $u->nama | $u->username | Role: " . $u->role_title . "\n";
}
