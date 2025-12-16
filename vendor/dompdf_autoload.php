<?php
/**
 * Simple Autoloader untuk DomPDF
 * Load file ini sebelum menggunakan DomPDF
 */

spl_autoload_register(function ($class) {
    // Handle Dompdf namespace
    if (strpos($class, 'Dompdf\\') === 0) {
        $baseDir = __DIR__ . '/dompdf/dompdf/src/';
        $relativeClass = substr($class, 7); // Remove 'Dompdf\' prefix
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        
        if (file_exists($file)) {
            require $file;
            return true;
        }
        
        // Check in lib/ folder for classmap classes (like Cpdf)
        // Cpdf is in lib/ but uses namespace Dompdf
        if ($relativeClass === 'Cpdf') {
            $libFile = __DIR__ . '/dompdf/dompdf/lib/Cpdf.php';
            if (file_exists($libFile)) {
                require $libFile;
                return true;
            }
        }
    }
    
    // Handle Masterminds namespace (HTML5 parser)
    if (strpos($class, 'Masterminds\\') === 0) {
        $baseDir = __DIR__ . '/masterminds/html5/src/';
        $relativeClass = substr($class, 12); // Remove 'Masterminds\' prefix
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        
        if (file_exists($file)) {
            require $file;
            return true;
        }
    }
    
    // Handle FontLib namespace
    if (strpos($class, 'FontLib\\') === 0) {
        $baseDir = __DIR__ . '/phenx/php-font-lib/src/FontLib/';
        $relativeClass = substr($class, 8); // Remove 'FontLib\' prefix
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        
        if (file_exists($file)) {
            require $file;
            return true;
        }
    }
    
    // Handle Sabberworm namespace (CSS Parser)
    if (strpos($class, 'Sabberworm\\CSS\\') === 0) {
        $baseDir = __DIR__ . '/sabberworm/php-css-parser/src/';
        $relativeClass = substr($class, 15); // Remove 'Sabberworm\CSS\' prefix
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        
        if (file_exists($file)) {
            require $file;
            return true;
        }
    }
    
    return false;
}, true, true); // Prepend to autoload stack

// Pre-load Cpdf class (it's in lib/ folder with namespace Dompdf)
if (file_exists(__DIR__ . '/dompdf/dompdf/lib/Cpdf.php')) {
    require_once __DIR__ . '/dompdf/dompdf/lib/Cpdf.php';
}
