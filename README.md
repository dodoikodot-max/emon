# E-Monitoring Temuan Audit Internal Bank Bengkulu

Aplikasi Laravel enterprise untuk mengelola pemeriksaan, temuan, rekomendasi, tindak lanjut Auditee, verifikasi Auditor, dashboard, laporan, notifikasi, dan audit trail.

## Teknologi

- Laravel 11
- PHP 8.2+
- MySQL 8+
- Bootstrap 5
- Chart.js
- Laravel Excel
- DomPDF

## Instalasi Ringkas

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Konfigurasi MySQL dan `FILESYSTEM_DISK=private` pada `.env`.

## Akun Demo

Akun dan kata sandi dibuat oleh seeder. Kata sandi wajib diganti pada login pertama.
