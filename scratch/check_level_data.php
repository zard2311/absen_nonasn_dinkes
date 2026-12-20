<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$counts = DB::table('pegawai')->select('level', DB::raw('count(*) as total'))->groupBy('level')->get();
foreach ($counts as $c) {
    echo "level: " . var_export($c->level, true) . " => total: " . $c->total . "\n";
}

$sample2 = DB::table('pegawai')->where('level', 2)->select('id', 'nama', 'nip', 'level', 'id_lokasi')->take(5)->get();
echo "\nSample level = 2:\n";
foreach ($sample2 as $s) {
    echo "ID: $s->id | $s->nama | level: $s->level | id_lokasi: $s->id_lokasi\n";
}
