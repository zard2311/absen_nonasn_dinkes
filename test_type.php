<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\Pegawai::first();
echo "First user ID: " . $user->id . "\n";
echo "Type of ID: " . gettype($user->id) . "\n";