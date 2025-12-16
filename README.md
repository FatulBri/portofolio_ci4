# Portfolio CodeIgniter 4

Aplikasi portfolio personal yang dibangun dengan CodeIgniter 4 Framework.

## Fitur

- ✅ Frontend Portfolio
- ✅ Blog Management
- ✅ CV/Biodata Management
- ✅ Portfolio Projects
- ✅ Certificates (Sertifikat)
- ✅ Daily Activities (Aktivitas Harian)
- ✅ Education (Pendidikan)
- ✅ Contact Form
- ✅ Admin Panel
- ✅ Export to PDF

## Requirements

- PHP 8.1 atau lebih tinggi
- MySQL/MariaDB
- Apache dengan mod_rewrite aktif
- Composer

## Instalasi

1. Clone repository ini
```bash
git clone https://github.com/FatulBri/portofolio_ci4.git
cd portofolio_ci4
```

2. Install dependencies
```bash
composer install
```

3. Setup Database
- Buat database MySQL
- Import database atau jalankan migrations:
```bash
php spark migrate
php spark db:seed AdminSeeder
```

4. Konfigurasi
- Copy `app/Config/Database.php` dan sesuaikan kredensial database Anda
- Sesuaikan `app/Config/App.php` untuk baseURL

5. Set Permissions
```bash
# Linux/Mac
chmod -R 755 writable/
```

## Login Admin

- **Username**: admin
- **Password**: admin123

## Struktur Project

```
portofolio_ci4/
├── app/                # Application code
│   ├── Config/        # Configuration files
│   ├── Controllers/   # Controllers
│   ├── Models/        # Models
│   ├── Views/         # Views
│   └── Database/      # Migrations & Seeds
├── public/            # Public files (web root)
├── system/            # CodeIgniter 4 system files
└── writable/          # Writable directory
```

## License

MIT License

## Author

Muhamad Fathul Bari
