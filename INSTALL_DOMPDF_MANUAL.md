# Instalasi DomPDF Manual (Tanpa Composer)

## Cara 1: Download dan Extract Manual

1. **Download DomPDF:**
   - Kunjungi: https://github.com/dompdf/dompdf/releases
   - Download versi terbaru (misalnya: `dompdf-2.0.4.zip`)

2. **Extract ke folder vendor:**
   - Extract file zip yang sudah didownload
   - Copy folder `dompdf-2.0.4` ke: `c:\xampp\htdocs\codeigniter4\vendor\dompdf\dompdf`
   - Pastikan struktur folder: `vendor/dompdf/dompdf/src/Dompdf.php` ada

3. **Download Dependencies:**
   - Download dari GitHub:
     - `phenx/php-font-lib`: https://github.com/PhenX/php-font-lib
     - `phenx/php-svg-lib`: https://github.com/PhenX/php-svg-lib  
     - `sabberworm/php-css-parser`: https://github.com/sabberworm/PHP-CSS-Parser
   - Extract masing-masing ke:
     - `vendor/phenx/php-font-lib`
     - `vendor/phenx/php-svg-lib`
     - `vendor/sabberworm/php-css-parser`

4. **Buat file autoload:**
   - File `vendor/autoload.php` sudah ada (dari CodeIgniter)
   - Pastikan DomPDF bisa di-load

## Cara 2: Menggunakan Composer (Jika Tersedia)

Jika Anda memiliki Composer terinstall:

```bash
cd c:\xampp\htdocs\codeigniter4
composer require dompdf/dompdf
```

## Verifikasi Instalasi

Setelah install, pastikan file berikut ada:
- `vendor/dompdf/dompdf/src/Dompdf.php`
- `vendor/autoload.php`

## Catatan Penting

- Pastikan extension PHP `ext-dom` dan `ext-mbstring` aktif
- Untuk XAMPP, biasanya sudah aktif secara default
- Jika masih error, cek file `writable/logs/log-*.log` untuk detail error
