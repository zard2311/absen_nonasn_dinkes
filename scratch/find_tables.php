<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$tables = DB::select('SHOW TABLES');
foreach ($tables as $t) {
    $arr = (array)$t;
    $name = reset($arr);
    if (preg_match('/(level|role|admin|user|akses|jenis)/i', $name)) {
        echo $name . "\n";
    }
}
