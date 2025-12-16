# Cara Deploy ke GitHub

## Prerequisites

1. **Install Git** (jika belum terinstall):
   - Download: https://git-scm.com/download/win
   - Install dengan default settings
   - Restart terminal/PowerShell setelah install

2. **Pastikan Anda sudah login ke GitHub** di browser

## Opsi 1: Menggunakan Script PowerShell (Mudah)

1. Buka PowerShell di folder project:
   ```powershell
   cd C:\xampp\htdocs\_fathulbari
   ```

2. Jalankan script:
   ```powershell
   .\deploy-to-github.ps1
   ```

3. Setelah script selesai, push ke GitHub:
   ```powershell
   git push -u origin main
   ```

## Opsi 2: Manual Command (Step by Step)

Jalankan command berikut satu per satu:

```powershell
# 1. Initialize repository
git init

# 2. Add semua file
git add .

# 3. Buat commit
git commit -m "Initial commit - Portfolio CI4"

# 4. Set branch ke main
git branch -M main

# 5. Tambahkan remote
git remote add origin https://github.com/FatulBri/portofolio_ci4.git

# 6. Push ke GitHub
git push -u origin main
```

## Opsi 3: Menggunakan GitHub Desktop (Paling Mudah)

1. Download GitHub Desktop: https://desktop.github.com/
2. Install dan login dengan akun GitHub Anda
3. Di GitHub Desktop:
   - File → Add Local Repository
   - Pilih folder: `C:\xampp\htdocs\_fathulbari`
   - Repository → Publish repository
   - Pilih "portofolio_ci4" dan klik "Publish repository"

## Catatan Penting

- File `.gitignore` sudah dibuat untuk exclude file-file yang tidak perlu
- File sensitif (seperti password database) sudah di-exclude
- `vendor/` folder tidak akan di-upload (install dengan `composer install` di server)

## Setelah Deploy

File-file yang di-exclude dari Git (perlu dibuat manual di server):
- File `.env` (jika menggunakan environment variables)
- Folder `writable/` (akan dibuat otomatis dengan permission yang benar)
- Folder `vendor/` (install dengan `composer install`)

## Troubleshooting

### Error: "git is not recognized"
- Pastikan Git sudah terinstall
- Restart terminal setelah install Git
- Atau gunakan GitHub Desktop

### Error: "Permission denied"
- Pastikan Anda sudah login ke GitHub
- Untuk HTTPS, GitHub akan meminta username dan Personal Access Token
- Atau gunakan GitHub Desktop yang sudah handle authentication

### Error: "Repository already exists"
- Repository sudah ada di GitHub
- Gunakan: `git remote set-url origin https://github.com/FatulBri/portofolio_ci4.git`
- Lalu: `git push -u origin main`

