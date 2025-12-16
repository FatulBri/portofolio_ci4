<?php
/**
 * Script untuk install DomPDF secara manual
 * Jalankan: php install_dompdf.php
 */

echo "=== Instalasi DomPDF ===\n\n";

$vendorDir = __DIR__ . '/vendor';
$dompdfDir = $vendorDir . '/dompdf/dompdf';

// Buat folder vendor jika belum ada
if (!is_dir($vendorDir)) {
    mkdir($vendorDir, 0755, true);
    echo "✓ Folder vendor dibuat\n";
}

// Cek apakah sudah terinstall
if (is_dir($dompdfDir)) {
    echo "⚠ DomPDF sudah terinstall di: $dompdfDir\n";
    echo "Hapus folder tersebut jika ingin reinstall.\n";
    exit(1);
}

echo "Mengunduh DomPDF...\n";

// URL download DomPDF
$zipUrl = 'https://github.com/dompdf/dompdf/archive/refs/tags/v2.0.4.zip';
$zipFile = $vendorDir . '/dompdf.zip';

// Download file
$zipContent = @file_get_contents($zipUrl);

if ($zipContent === false) {
    echo "❌ Gagal mengunduh DomPDF dari GitHub.\n";
    echo "Silakan download manual dari: https://github.com/dompdf/dompdf/releases\n";
    echo "Extract ke: $dompdfDir\n";
    exit(1);
}

// Simpan file zip
file_put_contents($zipFile, $zipContent);
echo "✓ File zip berhasil diunduh\n";

// Extract zip
if (class_exists('ZipArchive')) {
    $zip = new ZipArchive;
    if ($zip->open($zipFile) === TRUE) {
        // Extract ke folder sementara
        $tempDir = $vendorDir . '/temp_dompdf';
        $zip->extractTo($tempDir);
        $zip->close();
        
        // Pindahkan ke lokasi yang benar
        $extractedDir = $tempDir . '/dompdf-2.0.4';
        if (is_dir($extractedDir)) {
            // Buat folder dompdf/dompdf
            mkdir($dompdfDir, 0755, true);
            
            // Copy semua file
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($extractedDir, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::SELF_FIRST
            );
            
            foreach ($iterator as $item) {
                $dest = $dompdfDir . DIRECTORY_SEPARATOR . $iterator->getSubPathName();
                if ($item->isDir()) {
                    if (!is_dir($dest)) {
                        mkdir($dest, 0755, true);
                    }
                } else {
                    copy($item, $dest);
                }
            }
            
            // Hapus folder temp
            function deleteDir($dir) {
                if (!is_dir($dir)) return;
                $files = array_diff(scandir($dir), ['.', '..']);
                foreach ($files as $file) {
                    $path = $dir . '/' . $file;
                    is_dir($path) ? deleteDir($path) : unlink($path);
                }
                rmdir($dir);
            }
            deleteDir($tempDir);
            
            echo "✓ DomPDF berhasil diextract\n";
        }
    } else {
        echo "❌ Gagal membuka file zip\n";
        unlink($zipFile);
        exit(1);
    }
} else {
    echo "❌ Extension ZipArchive tidak tersedia\n";
    echo "Silakan install manual:\n";
    echo "1. Download dari: https://github.com/dompdf/dompdf/releases\n";
    echo "2. Extract ke: $dompdfDir\n";
    unlink($zipFile);
    exit(1);
}

// Hapus file zip
unlink($zipFile);

// Install dependencies DomPDF
echo "\nMengunduh dependencies DomPDF...\n";

$dependencies = [
    'phenx/php-font-lib' => 'https://github.com/PhenX/php-font-lib/archive/refs/heads/master.zip',
    'phenx/php-svg-lib' => 'https://github.com/PhenX/php-svg-lib/archive/refs/heads/master.zip',
    'sabberworm/php-css-parser' => 'https://github.com/sabberworm/PHP-CSS-Parser/archive/refs/heads/master.zip',
];

foreach ($dependencies as $package => $url) {
    $parts = explode('/', $package);
    $packageDir = $vendorDir . '/' . $parts[0] . '/' . $parts[1];
    
    if (is_dir($packageDir)) {
        echo "✓ $package sudah ada\n";
        continue;
    }
    
    echo "Mengunduh $package...\n";
    $zipContent = @file_get_contents($url);
    
    if ($zipContent !== false) {
        $zipFile = $vendorDir . '/' . $parts[1] . '.zip';
        file_put_contents($zipFile, $zipContent);
        
        if (class_exists('ZipArchive')) {
            $zip = new ZipArchive;
            if ($zip->open($zipFile) === TRUE) {
                mkdir($packageDir, 0755, true);
                $zip->extractTo($packageDir);
                $zip->close();
                unlink($zipFile);
                echo "✓ $package berhasil diinstall\n";
            }
        }
    }
}

// Update autoload
echo "\nMembuat autoload...\n";

$autoloadContent = <<<'PHP'
<?php
// Autoloader sederhana untuk DomPDF
spl_autoload_register(function ($class) {
    $prefix = 'Dompdf\\';
    $baseDir = __DIR__ . '/dompdf/dompdf/src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Load dependencies
if (file_exists(__DIR__ . '/phenx/php-font-lib/src/FontLib/Font.php')) {
    require_once __DIR__ . '/phenx/php-font-lib/src/FontLib/Font.php';
}
if (file_exists(__DIR__ . '/phenx/php-svg-lib/src/Svg/Svg.php')) {
    require_once __DIR__ . '/phenx/php-svg-lib/src/Svg/Svg.php';
}
if (file_exists(__DIR__ . '/sabberworm/php-css-parser/src/CSSParser.php')) {
    require_once __DIR__ . '/sabberworm/php-css-parser/src/CSSParser.php';
}
PHP;

file_put_contents($vendorDir . '/dompdf_autoload.php', $autoloadContent);
echo "✓ Autoloader dibuat\n";

echo "\n✅ Instalasi DomPDF selesai!\n";
echo "Lokasi: $dompdfDir\n";
echo "\nCatatan: Jika menggunakan composer, jalankan: composer dump-autoload\n";
