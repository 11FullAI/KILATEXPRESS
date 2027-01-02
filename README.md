# KILATEXPRESS
Website Monitoring Pengiriman dan Manajemen Pengaduan Pelanggan.

## 1. Tentang KILATEXPRESS
KILATEXPRESS membantu pelanggan memantau status pengiriman paket dan mempermudah pengelolaan pengaduan layanan secara transparan.

## 2. Fitur Utama
### Customer
- Cek status pengiriman (Tracking).
- Riwayat pengiriman.
- Membuat dan memantau status pengaduan.
### Admin
- Manajemen data pengiriman (Shipment).
- Mengelola dan menanggapi pengaduan pelanggan.
- Manajemen pengguna.

## 3. Teknologi
- Framework: CodeIgniter 4.4.8
- Database: MySQL/MariaDB
- Server: Apache

## 4. Persyaratan Sistem
- PHP 8.0+
- Composer
- MySQL/MariaDB 5.7+
- Ekstensi PHP: intl, mysqli, mbstring, gd

## 5. Instalasi
1. Clone repository ini.
2. Jalankan `composer install` di direktori root.
3. Buat file `.env` dengan menyalin dari `.env.example`: `cp .env.example .env`.
4. Sesuaikan konfigurasi database dan `app.baseURL` pada file `.env`.
5. Import struktur database (referensi skema database diperlukan).
6. Jalankan aplikasi melalui server web (Apache/PHP Spark).

## 6. Keamanan
- JANGAN PERNAH mengunggah file `.env` ke repository.
- Selalu gunakan kredensial yang berbeda untuk development dan production.

## 6. Konfigurasi Database
Karena migrasi CI4 belum tersedia pada repositori ini, struktur database harus diimpor secara manual:

1. Buat database baru di MySQL/MariaDB dengan nama `kilatexpress`.
2. Import file schema dari repositori menggunakan perintah SQL CLI atau phpMyAdmin:
   ```bash
   mysql -u [USERNAME] -p kilatexpress < database/schema.sql
   ```
3. Catatan penting:
   - File `database/schema.sql` hanya berisi struktur tabel (schema-only), tanpa data dummy atau akun pengguna.
   - Anda perlu mendaftarkan atau menyiapkan akun awal (*admin*/*customer*) secara aman sesuai kebutuhan pengujian.
