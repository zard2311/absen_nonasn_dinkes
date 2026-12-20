<?php
$rootDir = 'c:/xampp/htdocs/absensi-laravel';
$cutoff = strtotime('-2 days');

$modifiedFiles = [];

$it = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($rootDir, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

foreach ($it as $file) {
    if ($file->isDir()) continue;
    $path = str_replace('\\', '/', $file->getPathname());

    // Skip vendor, .git, storage/framework, storage/logs, scratch
    if (preg_match('#/(vendor|\.git|storage/framework|storage/logs|scratch|\.gemini)/#', $path)) {
        continue;
    }

    if ($file->getMTime() >= $cutoff) {
        $relPath = str_replace($rootDir . '/', '', $path);
        $modifiedFiles[] = [
            'file' => $relPath,
            'time' => date('Y-m-d H:i:s', $file->getMTime())
        ];
    }
}

usort($modifiedFiles, fn($a, $b) => strcmp($a['file'], $b['file']));

echo json_encode($modifiedFiles, JSON_PRETTY_PRINT);
