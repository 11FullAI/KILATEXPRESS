# KILATEXPRESS
### Website Monitoring Pengiriman dan Manajemen Pengaduan Pelanggan

## 1. Tentang KILATEXPRESS

**KILATEXPRESS** adalah sebuah website berbasis web yang dikembangkan untuk membantu pelanggan memantau proses pengiriman paket serta mempermudah penyampaian dan pengelolaan pengaduan terkait layanan pengiriman.

Website ini dirancang dengan mengambil inspirasi dari kebutuhan layanan perusahaan logistik, khususnya dalam hal transparansi informasi pengiriman dan penanganan keluhan pelanggan.

Melalui KILATEXPRESS, pelanggan dapat mengetahui perkembangan status paket, melihat riwayat pengiriman, menyampaikan keluhan, serta memantau proses penyelesaian pengaduan tanpa harus melakukan konfirmasi secara manual berulang kali.

Di sisi lain, admin memiliki fasilitas untuk mengelola data pengiriman, menerima pengaduan pelanggan, memberikan tanggapan, dan memperbarui status penyelesaian pengaduan.

## 2. Latar Belakang

Dalam layanan logistik, pelanggan membutuhkan informasi pengiriman yang jelas dan mudah diakses. Namun, kendala seperti keterlambatan pengiriman, informasi status paket yang kurang jelas, maupun kesulitan dalam menyampaikan keluhan dapat memengaruhi pengalaman pelanggan.

Oleh karena itu, diperlukan sebuah sistem yang dapat mengintegrasikan pemantauan pengiriman dan pengelolaan pengaduan dalam satu website.

KILATEXPRESS dikembangkan sebagai solusi berbasis web untuk menyediakan informasi pengiriman yang lebih terstruktur serta proses pengaduan yang lebih transparan dan mudah dipantau.

## 3. Tujuan Pengembangan

Website KILATEXPRESS memiliki beberapa tujuan utama:

1. Memudahkan pelanggan dalam memantau status dan perkembangan pengiriman paket.
2. Menyediakan informasi riwayat perjalanan pengiriman secara terstruktur.
3. Mempermudah pelanggan dalam menyampaikan pengaduan terkait pengiriman.
4. Memberikan transparansi mengenai proses penanganan dan penyelesaian pengaduan.
5. Membantu admin mengelola data pengiriman dan pengaduan pelanggan secara terpusat.
6. Meningkatkan kualitas pelayanan melalui sistem monitoring dan manajemen pengaduan berbasis web.

## 4. Fitur Website

### A. Fitur Pelanggan

- **Registrasi dan Login:** Pelanggan dapat membuat akun dan masuk ke dalam sistem.
- **Dashboard Pelanggan:** Menampilkan ringkasan informasi pengiriman dan pengaduan.
- **Monitoring Pengiriman:** Pelanggan dapat mencari informasi paket menggunakan nomor resi.
- **Riwayat Pengiriman:** Menampilkan perkembangan status pengiriman berdasarkan catatan yang tersedia.
- **Buat Pengaduan:** Pelanggan dapat mengirimkan keluhan terkait kendala pengiriman.
- **Upload Bukti Pengaduan:** Pelanggan dapat melampirkan gambar atau dokumen pendukung.
- **Monitoring Pengaduan:** Pelanggan dapat melihat status dan perkembangan penanganan pengaduan.
- **Riwayat Pengaduan:** Menampilkan daftar pengaduan yang pernah dibuat.
- **Penilaian Layanan:** Pelanggan dapat memberikan penilaian setelah pengaduan diselesaikan.

### B. Fitur Admin

- **Dashboard Admin:** Menampilkan ringkasan data pengiriman dan pengaduan.
- **Manajemen Pelanggan:** Mengelola informasi akun pelanggan.
- **Manajemen Pengiriman:** Mengelola informasi paket dan status pengiriman.
- **Manajemen Pengaduan:** Melihat dan mengelola pengaduan yang masuk.
- **Tanggapan Pengaduan:** Admin dapat memberikan respons kepada pelanggan.
- **Pembaruan Status:** Admin dapat memperbarui status penanganan pengaduan.
- **Riwayat Penanganan:** Menyimpan catatan perkembangan penanganan pengaduan.
- **Laporan:** Menampilkan ringkasan data pengaduan untuk membantu evaluasi layanan.

## 5. Alur Kerja Sistem

Secara umum, sistem KILATEXPRESS bekerja melalui alur berikut:

1. Pelanggan melakukan registrasi atau login.
2. Pelanggan masuk ke dashboard.
3. Pelanggan memasukkan nomor resi untuk memantau pengiriman.
4. Sistem menampilkan informasi dan riwayat status pengiriman yang tersimpan dalam database.
5. Jika terjadi kendala, pelanggan dapat membuat pengaduan dan melampirkan bukti.
6. Pengaduan masuk ke dashboard admin.
7. Admin memeriksa pengaduan, memberikan tanggapan, dan memperbarui status penanganan.
8. Pelanggan dapat melihat tanggapan dan perkembangan penyelesaian pengaduan.
9. Setelah pengaduan selesai, pelanggan dapat memberikan penilaian layanan.

## 6. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman backend |
| CodeIgniter 4 | Framework pengembangan website |
| MySQL/MariaDB | Pengelolaan database |
| HTML5 | Struktur halaman website |
| CSS3 | Pengaturan tampilan website |
| Bootstrap 5 | Framework desain responsif |
| JavaScript | Interaksi pada halaman website |
| XAMPP | Server pengembangan lokal |
| Visual Studio Code | Editor kode program |
| Git dan GitHub | Pengelolaan versi dan kolaborasi |

## 7. Hak Akses Pengguna

Website ini memiliki dua jenis pengguna utama:

| Hak Akses | Tanggung Jawab |
|---|---|
| Pelanggan | Memantau pengiriman, membuat pengaduan, melihat tanggapan, dan memberikan penilaian. |
| Admin | Mengelola pengiriman, memproses pengaduan, memberikan tanggapan, dan memantau laporan. |

## 8. Instalasi dan Menjalankan Website

### Persyaratan
- PHP 8.2 atau lebih baru.
- Composer.
- XAMPP.
- MySQL/MariaDB.
- Web browser.

### Langkah Instalasi

1. Clone repository:

   ```bash
   git clone [URL_REPOSITORY]
   ```

2. Masuk ke direktori proyek:

   ```bash
   cd kilatexpress
   ```

3. Instal dependensi:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   cp env .env
   ```

   Pada Windows, file `env` juga dapat disalin dan diubah namanya menjadi `.env` melalui File Explorer.

5. Atur konfigurasi database pada file `.env`:

   ```ini
   CI_ENVIRONMENT = development

   database.default.hostname = localhost
   database.default.database = kilatexpress
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

6. Buat database bernama `kilatexpress` melalui phpMyAdmin.

7. Jalankan migrasi database jika sudah tersedia:

   ```bash
   php spark migrate
   ```

8. Jalankan server pengembangan:

   ```bash
   php spark serve
   ```

9. Buka website melalui browser:

   ```text
   http://localhost:8080
   ```

## 9. Status Pengembangan

Proyek KILATEXPRESS dikembangkan secara bertahap.

- [ ] Persiapan lingkungan pengembangan
- [ ] Perancangan database
- [ ] Perancangan antarmuka website
- [ ] Sistem registrasi dan login
- [ ] Dashboard pelanggan
- [ ] Fitur monitoring pengiriman
- [ ] Fitur manajemen pengaduan
- [ ] Dashboard admin
- [ ] Sistem tanggapan dan pembaruan status
- [ ] Pengujian sistem
- [ ] Dokumentasi akhir

## 10. Batasan Sistem

Untuk menjaga ruang lingkup pengembangan, KILATEXPRESS pada tahap awal merupakan sistem monitoring dan pengaduan berbasis data yang dikelola di dalam website.

- Data pengiriman dikelola melalui sistem dan tidak otomatis terhubung dengan sistem internal perusahaan logistik.
- Informasi pelacakan berdasarkan data status yang tersimpan dalam database.
- Sistem belum menggunakan pelacakan GPS secara langsung.
- Pengaduan diproses oleh admin melalui dashboard website.
- Website dikembangkan sebagai proyek berbasis web, bukan aplikasi Android atau iOS.

## 11. Penutup

KILATEXPRESS diharapkan dapat menjadi solusi berbasis web yang membantu meningkatkan kemudahan pemantauan pengiriman dan transparansi penanganan pengaduan pelanggan.

Dengan mengintegrasikan fitur monitoring pengiriman dan manajemen pengaduan dalam satu sistem, website ini diharapkan dapat memberikan pengalaman pelayanan yang lebih terstruktur, informatif, dan mudah digunakan.

---

**Nama Proyek:** KILATEXPRESS  
**Jenis Proyek:** Website Monitoring Pengiriman dan Manajemen Pengaduan Pelanggan  
**Framework:** CodeIgniter 4  
**Database:** MySQL/MariaDB  
**Platform:** Web