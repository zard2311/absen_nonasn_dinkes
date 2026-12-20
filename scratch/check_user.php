<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$amsori = DB::table('pegawai')->where('nama', 'like', '%AMSORI%')->first(['id', 'nama', 'username', 'level', 'id_lokasi']);
echo "AMSORI: " . json_encode($amsori) . PHP_EOL;

$allLevels = DB::table('pegawai')->select('level', DB::raw('count(*) as c'))->groupBy('level')->get();
echo "Levels: " . json_encode($allLevels) . PHP_EOL;

$searchTest = DB::table('pegawai')->where('nama', 'like', '%user%')->orWhere('username', 'like', '%user%')->get(['id', 'nama', 'username', 'level', 'id_lokasi']);
echo "User search: " . json_encode($searchTest) . PHP_EOL;
