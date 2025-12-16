<?php

if (!function_exists('format_blog_content')) {
    /**
     * Format plain text konten blog menjadi HTML yang rapi
     * 
     * Aturan:
     * - Baris kosong = paragraf baru
     * - Tanda "-" di awal baris = bullet list
     * - Tanda "1." "2." "3." = numbered list
     * - Line break otomatis diproses
     * 
     * @param string $content Konten plain text
     * @return string HTML formatted content
     */
    function format_blog_content($content)
    {
        if (empty($content)) {
            return '';
        }

        // Escape XSS terlebih dahulu
        $content = esc($content);
        
        // Split menjadi baris
        $lines = explode("\n", $content);
        $formatted = [];
        $inList = false;
        $inNumberedList = false;
        $currentParagraph = [];
        
        foreach ($lines as $line) {
            $line = rtrim($line);
            
            // Baris kosong = tutup list jika ada, lalu paragraf baru
            if (empty($line)) {
                if ($inList) {
                    $formatted[] = '</ul>';
                    $inList = false;
                }
                if ($inNumberedList) {
                    $formatted[] = '</ol>';
                    $inNumberedList = false;
                }
                // Simpan paragraf yang sedang dikumpulkan
                if (!empty($currentParagraph)) {
                    $formatted[] = '<p>' . implode(' ', $currentParagraph) . '</p>';
                    $currentParagraph = [];
                }
                continue;
            }
            
            // Cek bullet list (dimulai dengan "-" atau "*")
            if (preg_match('/^[-*]\s+(.+)$/', $line, $matches)) {
                // Simpan paragraf yang sedang dikumpulkan
                if (!empty($currentParagraph)) {
                    $formatted[] = '<p>' . implode(' ', $currentParagraph) . '</p>';
                    $currentParagraph = [];
                }
                if ($inNumberedList) {
                    $formatted[] = '</ol>';
                    $inNumberedList = false;
                }
                if (!$inList) {
                    $formatted[] = '<ul>';
                    $inList = true;
                }
                $formatted[] = '<li>' . trim($matches[1]) . '</li>';
                continue;
            }
            
            // Cek numbered list (dimulai dengan angka diikuti titik dan spasi)
            if (preg_match('/^(\d+)\.\s+(.+)$/', $line, $matches)) {
                // Simpan paragraf yang sedang dikumpulkan
                if (!empty($currentParagraph)) {
                    $formatted[] = '<p>' . implode(' ', $currentParagraph) . '</p>';
                    $currentParagraph = [];
                }
                if ($inList) {
                    $formatted[] = '</ul>';
                    $inList = false;
                }
                if (!$inNumberedList) {
                    $formatted[] = '<ol>';
                    $inNumberedList = true;
                }
                $formatted[] = '<li>' . trim($matches[2]) . '</li>';
                continue;
            }
            
            // Baris biasa - tutup list jika ada
            if ($inList) {
                $formatted[] = '</ul>';
                $inList = false;
            }
            if ($inNumberedList) {
                $formatted[] = '</ol>';
                $inNumberedList = false;
            }
            
            // Kumpulkan baris untuk paragraf (gabungkan dengan spasi)
            $currentParagraph[] = $line;
        }
        
        // Simpan paragraf terakhir jika ada
        if (!empty($currentParagraph)) {
            $formatted[] = '<p>' . implode(' ', $currentParagraph) . '</p>';
        }
        
        // Tutup list yang masih terbuka
        if ($inList) {
            $formatted[] = '</ul>';
        }
        if ($inNumberedList) {
            $formatted[] = '</ol>';
        }
        
        return implode("\n", $formatted);
    }
}
