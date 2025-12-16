# Script untuk deploy ke GitHub
# Pastikan Git sudah terinstall terlebih dahulu

Write-Host "=== Deploy Portfolio CI4 ke GitHub ===" -ForegroundColor Green
Write-Host ""

# Check if git is installed
try {
    $gitVersion = git --version
    Write-Host "Git ditemukan: $gitVersion" -ForegroundColor Green
} catch {
    Write-Host "ERROR: Git belum terinstall!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Silakan install Git terlebih dahulu:" -ForegroundColor Yellow
    Write-Host "1. Download dari: https://git-scm.com/download/win" -ForegroundColor Yellow
    Write-Host "2. Install Git" -ForegroundColor Yellow
    Write-Host "3. Restart terminal dan jalankan script ini lagi" -ForegroundColor Yellow
    exit 1
}

Write-Host ""
Write-Host "Menjalankan Git commands..." -ForegroundColor Cyan

# Initialize git repository (if not already)
if (!(Test-Path ".git")) {
    Write-Host "Menginisialisasi repository..." -ForegroundColor Yellow
    git init
} else {
    Write-Host "Repository sudah diinisialisasi" -ForegroundColor Green
}

# Add all files
Write-Host "Menambahkan file ke staging..." -ForegroundColor Yellow
git add .

# Check if there are changes to commit
$status = git status --porcelain
if ($status) {
    Write-Host "Membuat commit..." -ForegroundColor Yellow
    git commit -m "Initial commit - Portfolio CI4"
} else {
    Write-Host "Tidak ada perubahan untuk di-commit" -ForegroundColor Yellow
}

# Set branch to main
Write-Host "Mengatur branch ke main..." -ForegroundColor Yellow
git branch -M main

# Add remote (will fail if already exists, that's OK)
Write-Host "Menambahkan remote repository..." -ForegroundColor Yellow
git remote remove origin 2>$null
git remote add origin https://github.com/FatulBri/portofolio_ci4.git

Write-Host ""
Write-Host "=== Siap untuk push! ===" -ForegroundColor Green
Write-Host ""
Write-Host "Untuk push ke GitHub, jalankan:" -ForegroundColor Cyan
Write-Host "  git push -u origin main" -ForegroundColor White
Write-Host ""
Write-Host "Atau jika perlu login, GitHub akan meminta kredensial." -ForegroundColor Yellow
Write-Host ""

