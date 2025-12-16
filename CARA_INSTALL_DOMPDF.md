# Cara Install DomPDF untuk Fitur Download PDF

## ✅ File Zip Sudah Terdownload!

File zip DomPDF sudah tersedia di: `vendor/dompdf.zip`

Langkah selanjutnya: **Extract file zip tersebut secara manual** (karena extension zip belum aktif).

---

## ⚠️ PENTING: Extension ZipArchive Tidak Aktif

Extension `zip` di PHP Anda tidak aktif. Berikut cara mengaktifkannya:

### Aktifkan Extension Zip di XAMPP

1. **Buka file php.ini:**
   - Lokasi: `C:\xampp\php\php.ini`
   - Atau cek lokasi dengan: `php --ini`

2. **Cari baris berikut (hapus tanda `;` di depannya):**
   ```ini
   ;extension=zip
   ```
   Menjadi:
   ```ini
   extension=zip
   ```

3. **Restart Apache** di XAMPP Control Panel

4. **Verifikasi:**
   ```bash
   php -m | findstr zip
   ```
   Harus menampilkan: `zip`

---

## Setelah Extension Zip Aktif

### Opsi 1: Menggunakan Script Download Otomatis

Jalankan script yang sudah saya buat:

```bash
php download_dompdf.php
```

Script ini akan:
- Download DomPDF dari GitHub
- Extract otomatis
- Install ke folder `vendor/dompdf/dompdf`

### Opsi 2: Extract File Zip yang Sudah Terdownload (CARA TERMUDAH)

**File zip sudah tersedia di:** `c:\xampp\htdocs\codeigniter4\vendor\dompdf.zip`

1. **Extract file zip:**
   - Buka file: `c:\xampp\htdocs\codeigniter4\vendor\dompdf.zip`
   - Extract ke folder: `c:\xampp\htdocs\codeigniter4\vendor\`
   - Akan muncul folder: `dompdf-2.0.4`

2. **Rename dan pindahkan:**
   - Rename folder `dompdf-2.0.4` menjadi `dompdf`
   - Pindahkan ke: `c:\xampp\htdocs\codeigniter4\vendor\dompdf\dompdf`
   - Struktur akhir: `vendor/dompdf/dompdf/src/Dompdf.php`

3. **Verifikasi:**
   - Pastikan file `vendor/dompdf/dompdf/src/Dompdf.php` ada
   - Jika sudah ada, fitur download PDF siap digunakan!

### Opsi 3: Download Ulang (Jika File Zip Tidak Ada)

1. **Download DomPDF:**
   - Buka: https://github.com/dompdf/dompdf/releases
   - Download: `dompdf-2.0.4.zip` (atau versi terbaru)

2. **Extract Manual:**
   - Extract file zip yang sudah didownload
   - Copy folder hasil extract ke: `c:\xampp\htdocs\codeigniter4\vendor\dompdf\dompdf`
   - Pastikan struktur: `vendor/dompdf/dompdf/src/Dompdf.php` ada

3. **Download Dependencies (Opsional, tapi disarankan):**
   - `phenx/php-font-lib`: https://github.com/PhenX/php-font-lib
   - `phenx/php-svg-lib`: https://github.com/PhenX/php-svg-lib
   - `sabberworm/php-css-parser`: https://github.com/sabberworm/PHP-CSS-Parser
   
   Extract masing-masing ke folder `vendor/` sesuai nama package.

### Opsi 4: Menggunakan Composer (Jika Tersedia)

Jika Anda memiliki Composer terinstall:

```bash
cd c:\xampp\htdocs\codeigniter4
composer require dompdf/dompdf
```

---

## Verifikasi Instalasi

Setelah install, pastikan file berikut ada:
- ✅ `vendor/dompdf/dompdf/src/Dompdf.php`
- ✅ `vendor/autoload.php` (sudah ada dari CodeIgniter)

## Test Fitur

1. Buka halaman detail CV: `http://localhost/codeigniter4/biodata-cv/detail/{id}`
2. Klik tombol "Download PDF"
3. PDF akan terdownload otomatis

## Troubleshooting

### Error: "Class 'Dompdf\Dompdf' not found"
- Pastikan file `vendor/dompdf/dompdf/src/Dompdf.php` ada
- Pastikan `vendor/autoload.php` bisa di-load

### Error: "Extension dom not found"
- Aktifkan extension `ext-dom` di php.ini
- Restart Apache

### Error: "Extension mbstring not found"  
- Aktifkan extension `ext-mbstring` di php.ini
- Restart Apache

---

## Catatan

- Extension `ext-dom` dan `ext-mbstring` biasanya sudah aktif di XAMPP
- Extension `ext-zip` perlu diaktifkan manual untuk extract otomatis
- Jika tidak bisa install otomatis, gunakan cara manual (Opsi 2)
