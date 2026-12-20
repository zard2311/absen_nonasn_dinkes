<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$provider = Auth::createUserProvider('users');
$model = $provider->retrieveById(1);
echo "Retrieved by ID 1: " . ($model ? $model->username : 'Not Found') . "\n";