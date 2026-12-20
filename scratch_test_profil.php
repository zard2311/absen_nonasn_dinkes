<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\Pegawai::find(7);
auth()->login($user);

echo "Testing ProfilIndex for user {$user->id} - {$user->nama}...\n";

$component = new \App\Livewire\ProfilIndex();
$component->mount();

echo "Mount success! nama: {$component->nama}, username: {$component->username}, role: {$component->role_title}\n";

// Test Tab Biodata render
$component->activeTab = 'biodata';
$view1 = $component->render();
$html1 = $view1->render();
echo "Tab Biodata render success! HTML length: " . strlen($html1) . "\n";

// Test Tab Kepegawaian render
$component->activeTab = 'kepegawaian';
$view2 = $component->render();
$html2 = $view2->render();
echo "Tab Kepegawaian render success! HTML length: " . strlen($html2) . "\n";

// Test Tab Keamanan render
$component->activeTab = 'keamanan';
$view3 = $component->render();
$html3 = $view3->render();
echo "Tab Keamanan render success! HTML length: " . strlen($html3) . "\n";

// Test saving profil
$component->hp = '081234567890';
$component->email = 'aep.saefudin@diskes.jabarprov.go.id';
$component->simpanProfil();

$updated = \App\Models\Pegawai::find(7);
echo "Simpan profil success! DB hp: {$updated->hp}, DB email: {$updated->email}\n";

echo "ALL TESTS PASSED!\n";
