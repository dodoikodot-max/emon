# E-Monitoring Temuan Audit Internal Bank Bengkulu

Aplikasi Laravel untuk mengelola pemeriksaan, temuan, rekomendasi, tindak lanjut Auditee, verifikasi Auditor, dashboard, laporan, notifikasi, dan audit trail.

## Teknologi dan kebutuhan

- Laravel 13
- PHP 8.3 atau lebih baru
- MySQL 8+
- Composer 2
- Ekstensi PHP: BCMath, Ctype, cURL, Fileinfo, JSON, Mbstring, OpenSSL, PDO MySQL, Tokenizer, XML
- Bootstrap 5, Chart.js, Laravel Excel, DomPDF

## Instalasi lokal (Windows/Laragon)

1. Aktifkan PHP 8.3 di Laragon. Buka Laragon Terminal dan pastikan `php -v` menunjukkan versi 8.3+.
2. Buat database MySQL bernama `emon_audit`.
3. Dari folder repository, jalankan:

```bat
composer update
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

4. Buka `http://127.0.0.1:8000`.

`composer update` membuat `composer.lock` berdasarkan PHP dan paket yang tersedia. Simpan file tersebut di version control; setelah itu gunakan `composer install` untuk instalasi yang konsisten.

Cache, session, dan queue lokal dikonfigurasi ke file/sync agar instalasi awal tidak bergantung pada tabel infrastruktur cache/queue. Bukti audit disimpan di private disk dan tidak boleh dipublikasikan sebagai file statis.

## Akun demo

Seeder menyediakan akun demo auditor, auditee, dan administrator dengan kata sandi awal `ChangeMe123!`. Ganti kata sandi segera; jangan gunakan akun atau data demo di production.

## Catatan kesiapan

Data seeder adalah data demonstrasi, bukan data audit atau data nasabah Bank Bengkulu. Konfigurasi dependensi dan aplikasi harus diuji di PHP 8.3 sebelum dipakai; jangan deploy ke production sebelum seluruh alur, hak akses, backup, email, dan penyimpanan bukti diverifikasi.
