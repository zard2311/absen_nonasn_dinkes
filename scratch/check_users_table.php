<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Table: users ===\n";
try {
    $cols = DB::select("DESCRIBE users");
    foreach ($cols as $c) echo "  $c->Field ($c->Type)\n";
    $sample = DB::table('users')->limit(5)->get();
    echo "Count: " . DB::table('users')->count() . "\n";
    echo json_encode($sample, JSON_PRETTY_PRINT) . "\n";
} catch(Exception $e) { echo $e->getMessage() . "\n"; }

echo "\n=== Table: k_d_users ===\n";
try {
    $cols = DB::select("DESCRIBE k_d_users");
    foreach ($cols as $c) echo "  $c->Field ($c->Type)\n";
    $sample = DB::table('k_d_users')->limit(5)->get();
    echo "Count: " . DB::table('k_d_users')->count() . "\n";
    echo json_encode($sample, JSON_PRETTY_PRINT) . "\n";
} catch(Exception $e) { echo $e->getMessage() . "\n"; }
