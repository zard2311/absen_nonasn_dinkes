<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$tables = ['pengajuan_cuti','jenis_cuti','jenis_pengajuan_cuti','cuti','cuti_tahunan','cuti_file'];
foreach ($tables as $t) {
    try {
        $cols = DB::select("DESCRIBE `$t`");
        echo "=== $t ===\n";
        foreach ($cols as $c) {
            echo "  $c->Field ($c->Type) NULL=$c->Null KEY=$c->Key DEFAULT=" . ($c->Default ?? 'null') . "\n";
        }
        // show sample data
        $rows = DB::table($t)->limit(3)->get();
        if ($rows->count()) {
            echo "  [Sample] " . json_encode($rows->first()) . "\n";
        }
        echo "\n";
    } catch (Exception $e) {
        echo "Table $t: " . $e->getMessage() . "\n\n";
    }
}
