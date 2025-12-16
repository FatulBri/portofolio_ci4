# Cara Akses Aplikasi CodeIgniter 4

## Setup XAMPP

### Opsi 1: Akses dari Root Folder (Recommended)
Akses aplikasi langsung dari:
```
http://localhost/codeigniter4/
```

**URL yang Benar:**
- Home: `http://localhost/codeigniter4/`
- Aktivitas: `http://localhost/codeigniter4/aktivitas`
- Biodata: `http://localhost/codeigniter4/biodata`
- Pendidikan: `http://localhost/codeigniter4/pendidikan`
- Login Admin: `http://localhost/codeigniter4/auth/login`
- Admin Panel: `http://localhost/codeigniter4/admin/aktivitas` (setelah login)

**TIDAK PERLU** menambahkan `/index.php/` di URL!

### Opsi 2: Akses dari Public Folder
Jika opsi 1 tidak bekerja, akses langsung dari public:
```
http://localhost/codeigniter4/public/
```

## Troubleshooting

### Error 404 Not Found

**Solusi 1: Pastikan mod_rewrite aktif**
1. Buka `httpd.conf` di XAMPP
2. Cari baris: `#LoadModule rewrite_module modules/mod_rewrite.so`
3. Hapus tanda `#` di depannya
4. Restart Apache

**Solusi 2: Cek .htaccess**
- Pastikan file `.htaccess` ada di folder root dan public
- Pastikan Apache mengizinkan `.htaccess` (AllowOverride All)

**Solusi 3: Gunakan URL dengan index.php**
Jika mod_rewrite tidak aktif, gunakan:
```
http://localhost/codeigniter4/index.php/admin/aktivitas
```

**Solusi 4: Cek Base URL**
Pastikan di `app/Config/App.php`:
```php
public string $baseURL = 'http://localhost/codeigniter4/';
```

## Login Admin

**Default Credentials:**
- Username: `admin`
- Password: `admin123`

**URL Login:**
- `http://localhost/codeigniter4/auth/login`

Setelah login, semua route `/admin/*` akan terproteksi.
