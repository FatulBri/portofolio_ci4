# Instalasi DomPDF untuk Fitur Download PDF

## Cara Install DomPDF

### Opsi 1: Menggunakan Composer (Recommended)
Jalankan command berikut di terminal/command prompt di folder project:

```bash
composer require dompdf/dompdf
```

### Opsi 2: Manual Install
Jika composer tidak tersedia, download DomPDF dari:
https://github.com/dompdf/dompdf/releases

Extract ke folder `vendor/dompdf/dompdf`

## Verifikasi Instalasi
Setelah install, pastikan file berikut ada:
- `vendor/dompdf/dompdf/src/Dompdf.php`
- `vendor/autoload.php`

## Catatan
- Pastikan extension `ext-dom` dan `ext-mbstring` sudah aktif di PHP
- Untuk XAMPP, biasanya sudah aktif secara default
