<?php
/**
 * Download Masterminds HTML5
 */

$vendorDir = __DIR__ . '/vendor';
$targetDir = $vendorDir . '/masterminds/html5';

if (is_dir($targetDir)) {
    echo "Masterminds HTML5 sudah ada\n";
    exit(0);
}

echo "Mengunduh Masterminds HTML5...\n";

// Try multiple URLs
$urls = [
    'https://github.com/Masterminds/html5-php/archive/refs/heads/2.x.zip',
    'https://github.com/Masterminds/html5-php/archive/refs/tags/v2.8.1.zip',
    'https://github.com/Masterminds/html5-php/archive/refs/tags/v2.7.6.zip',
];

$zipContent = false;
foreach ($urls as $url) {
    echo "Mencoba: $url\n";
    
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $zipContent = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200 && strlen($zipContent) > 1000) {
            echo "✓ Berhasil mengunduh\n";
            break;
        }
    } elseif (ini_get('allow_url_fopen')) {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: Mozilla/5.0\r\n",
                'timeout' => 30
            ]
        ]);
        $zipContent = @file_get_contents($url, false, $context);
        if ($zipContent && strlen($zipContent) > 1000) {
            echo "✓ Berhasil mengunduh\n";
            break;
        }
    }
}

if (!$zipContent || strlen($zipContent) < 1000) {
    echo "❌ Gagal mengunduh. Silakan download manual dari:\n";
    echo "https://github.com/Masterminds/html5-php/releases\n";
    echo "Extract ke: $targetDir\n";
    exit(1);
}

$zipFile = $vendorDir . '/html5.zip';
file_put_contents($zipFile, $zipContent);
echo "✓ File zip tersimpan\n";

if (class_exists('ZipArchive')) {
    $zip = new ZipArchive;
    if ($zip->open($zipFile) === TRUE) {
        $tempDir = $vendorDir . '/temp_html5_' . time();
        mkdir($tempDir, 0755, true);
        $zip->extractTo($tempDir);
        $zip->close();
        
        // Find extracted folder
        $dirs = glob($tempDir . '/html5-*');
        if (empty($dirs)) {
            $dirs = glob($tempDir . '/*');
        }
        
        if (!empty($dirs) && is_dir($dirs[0])) {
            mkdir($targetDir, 0755, true);
            copyDir($dirs[0], $targetDir);
            deleteDir($tempDir);
            echo "✓ Masterminds HTML5 berhasil diinstall\n";
        }
        unlink($zipFile);
    }
} else {
    echo "⚠ Extension ZipArchive tidak tersedia. File zip tersimpan di: $zipFile\n";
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
