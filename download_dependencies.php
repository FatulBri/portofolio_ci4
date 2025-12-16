<?php
/**
 * Download dependencies DomPDF
 */

echo "=== Download Dependencies DomPDF ===\n\n";

$vendorDir = __DIR__ . '/vendor';

// Dependencies yang diperlukan
$dependencies = [
    'masterminds/html5' => [
        'url' => 'https://github.com/Masterminds/html5-php/archive/refs/heads/2.x.zip',
        'target' => 'masterminds/html5',
        'extract_to' => 'html5-2.x'
    ],
    'phenx/php-font-lib' => [
        'url' => 'https://github.com/PhenX/php-font-lib/archive/refs/heads/master.zip',
        'target' => 'phenx/php-font-lib',
        'extract_to' => 'php-font-lib-master'
    ],
    'phenx/php-svg-lib' => [
        'url' => 'https://github.com/PhenX/php-svg-lib/archive/refs/heads/master.zip',
        'target' => 'phenx/php-svg-lib',
        'extract_to' => 'php-svg-lib-master'
    ],
];

foreach ($dependencies as $package => $info) {
    $targetDir = $vendorDir . '/' . $info['target'];
    
    // Skip jika sudah ada
    if (is_dir($targetDir)) {
        echo "✓ $package sudah ada\n";
        continue;
    }
    
    echo "Mengunduh $package...\n";
    
    // Download
    $zipContent = false;
    if (function_exists('curl_init')) {
        $ch = curl_init($info['url']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'PHP');
        $zipContent = curl_exec($ch);
        curl_close($ch);
    } elseif (ini_get('allow_url_fopen')) {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: PHP\r\n",
                'timeout' => 30
            ]
        ]);
        $zipContent = @file_get_contents($info['url'], false, $context);
    }
    
    if ($zipContent === false || strlen($zipContent) < 1000) {
        echo "⚠ Gagal mengunduh $package\n";
        continue;
    }
    
    $zipFile = $vendorDir . '/' . basename($info['target']) . '.zip';
    file_put_contents($zipFile, $zipContent);
    echo "✓ File zip berhasil diunduh\n";
    
    // Extract jika ZipArchive tersedia
    if (class_exists('ZipArchive')) {
        $zip = new ZipArchive;
        if ($zip->open($zipFile) === TRUE) {
            $tempDir = $vendorDir . '/temp_' . time();
            mkdir($tempDir, 0755, true);
            $zip->extractTo($tempDir);
            $zip->close();
            
            // Pindahkan ke lokasi yang benar
            $extractedDir = $tempDir . '/' . $info['extract_to'];
            if (is_dir($extractedDir)) {
                mkdir($targetDir, 0755, true);
                copyDir($extractedDir, $targetDir);
                deleteDir($tempDir);
                echo "✓ $package berhasil diinstall\n";
            }
            unlink($zipFile);
        }
    } else {
        echo "⚠ Extension ZipArchive tidak tersedia. File zip tersimpan di: $zipFile\n";
        echo "   Silakan extract manual ke: $targetDir\n";
    }
}

function copyDir($src, $dst) {
    $dir = opendir($src);
    @mkdir($dst, 0755, true);
    while (($file = readdir($dir)) !== false) {
        if ($file != '.' && $file != '..') {
            $srcFile = $src . '/' . $file;
            $dstFile = $dst . '/' . $file;
            if (is_dir($srcFile)) {
                copyDir($srcFile, $dstFile);
            } else {
                copy($srcFile, $dstFile);
            }
        }
    }
    closedir($dir);
}

function deleteDir($dir) {
    if (!is_dir($dir)) return;
    $files = array_diff(scandir($dir), ['.', '..']);
    foreach ($files as $file) {
        $path = $dir . '/' . $file;
        is_dir($path) ? deleteDir($path) : unlink($path);
    }
    rmdir($dir);
}

echo "\n✅ Selesai!\n";
