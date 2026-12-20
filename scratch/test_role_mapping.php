<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$fajar = \App\Models\Pegawai::find(4);
echo "User: $fajar->nama | Level: $fajar->level\n";
echo "isSuperAdmin: " . ($fajar->isSuperAdmin() ? 'YES' : 'NO') . "\n";
echo "isAdminUptd: " . ($fajar->isAdminUptd() ? 'YES' : 'NO') . "\n";
echo "isAdmin: " . ($fajar->isAdmin() ? 'YES' : 'NO') . "\n";
echo "isPegawai: " . ($fajar->isPegawai() ? 'YES' : 'NO') . "\n";
echo "Role Title: " . $fajar->role_title . "\n";

echo "\n--- Summary Roles with New Mapping ---\n";
$superAdmins = \App\Models\Pegawai::where('level', 1)->count();
$adminUptds = \App\Models\Pegawai::where('level', 3)->count();
$pegawaiLevel2 = \App\Models\Pegawai::where('level', 2)->count();
$pegawaiNull = \App\Models\Pegawai::whereNull('level')->count();

echo "Super Admin (Level 1): $superAdmins\n";
echo "Admin UPTD / RS (Level 3 - Baru): $adminUptds\n";
echo "Pegawai Biasa (Level 2): $pegawaiLevel2\n";
echo "Pegawai Biasa (Level NULL): $pegawaiNull\n";
