<?php
/**
 * Script untuk download DomPDF (menggunakan cURL atau file_get_contents)
 * Jalankan: php download_dompdf.php
 */

echo "=== Download DomPDF ===\n\n";

$vendorDir = __DIR__ . '/vendor';
$dompdfDir = $vendorDir . '/dompdf/dompdf';

// Buat folder vendor jika belum ada
if (!is_dir($vendorDir)) {
    mkdir($vendorDir, 0755, true);
    echo "✓ Folder vendor dibuat\n";
}

// Cek apakah sudah terinstall
if (is_dir($dompdfDir) && file_exists($dompdfDir . '/src/Dompdf.php')) {
    echo "✓ DomPDF sudah terinstall di: $dompdfDir\n";
    exit(0);
}

echo "Mengunduh DomPDF dari GitHub...\n";
echo "URL: https://github.com/dompdf/dompdf/archive/refs/tags/v2.0.4.zip\n\n";

$zipUrl = 'https://github.com/dompdf/dompdf/archive/refs/tags/v2.0.4.zip';
$zipFile = $vendorDir . '/dompdf.zip';

// Download menggunakan cURL atau file_get_contents
$zipContent = false;

if (function_exists('curl_init')) {
    echo "Menggunakan cURL...\n";
    $ch = curl_init($zipUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $zipContent = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        $zipContent = false;
    }
}

if ($zipContent === false && ini_get('allow_url_fopen')) {
    echo "Menggunakan file_get_contents...\n";
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: PHP\r\n",
            'timeout' => 30
        ]
    ]);
    $zipContent = @file_get_contents($zipUrl, false, $context);
}

if ($zipContent === false || strlen($zipContent) < 1000) {
    echo "\n❌ Gagal mengunduh DomPDF.\n\n";
    echo "Silakan download manual:\n";
    echo "1. Buka: https://github.com/dompdf/dompdf/releases\n";
    echo "2. Download: dompdf-2.0.4.zip\n";
    echo "3. Extract ke: $dompdfDir\n";
    echo "4. Pastikan file ada di: $dompdfDir/src/Dompdf.php\n";
    exit(1);
}

// Simpan file zip
file_put_contents($zipFile, $zipContent);
$fileSize = filesize($zipFile);
echo "✓ File zip berhasil diunduh (" . number_format($fileSize / 1024, 2) . " KB)\n";

// Cek apakah ZipArchive tersedia
if (!class_exists('ZipArchive')) {
    echo "\n⚠ Extension ZipArchive tidak tersedia di PHP.\n";
    echo "File zip sudah tersimpan di: $zipFile\n";
    echo "\nSilakan extract manual:\n";
    echo "1. Buka file: $zipFile\n";
    echo "2. Extract ke: $vendorDir\n";
    echo "3. Rename folder 'dompdf-2.0.4' menjadi 'dompdf'\n";
    echo "4. Pindahkan ke: $dompdfDir\n";
    echo "\nAtau install extension ZipArchive di php.ini:\n";
    echo "extension=zip\n";
    exit(1);
}

// Extract zip
echo "Mengextract file...\n";
$zip = new ZipArchive;
if ($zip->open($zipFile) === TRUE) {
    // Extract ke folder sementara
    $tempDir = $vendorDir . '/temp_dompdf_' . time();
    mkdir($tempDir, 0755, true);
    
    $zip->extractTo($tempDir);
    $zip->close();
    
    // Cari folder yang diextract
    $extractedDirs = glob($tempDir . '/dompdf-*');
    if (empty($extractedDirs)) {
        echo "❌ Struktur folder tidak sesuai\n";
        deleteDir($tempDir);
        unlink($zipFile);
        exit(1);
    }
    
    $extractedDir = $extractedDirs[0];
    
    // Buat folder tujuan
    mkdir($dompdfDir, 0755, true);
    
    // Copy semua file
    copyDir($extractedDir, $dompdfDir);
    
    // Hapus folder temp dan zip
    deleteDir($tempDir);
    unlink($zipFile);
    
    echo "✓ DomPDF berhasil diextract ke: $dompdfDir\n";
    
    // Verifikasi
    if (file_exists($dompdfDir . '/src/Dompdf.php')) {
        echo "✓ Verifikasi: File DomPDF.php ditemukan\n";
        echo "\n✅ Instalasi DomPDF selesai!\n";
    } else {
        echo "⚠ Peringatan: File DomPDF.php tidak ditemukan\n";
    }
} else {
    echo "❌ Gagal membuka file zip\n";
    exit(1);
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
