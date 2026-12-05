<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="320" alt="Laravel Logo">
  </a>
</p>

<h1 align="center">🏥 SiKlinik — Sistem Informasi Klinik</h1>

<p align="center">
  Aplikasi Web Pendaftaran, Rekam Kunjungan, dan Laporan Keuangan Klinik Pratama<br>
  <strong>Mini Proyek Mata Kuliah Basis Data Lanjut (Studi Kasus 4)</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Laravel-Framework-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/MySQL%2FMariaDB-db__klinik-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 5">
  <img src="https://img.shields.io/badge/Chart.js-Grafik-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white" alt="Chart.js">
</p>

---

## 📖 Tentang Aplikasi

**SiKlinik** adalah aplikasi web yang dibuat untuk menggantikan pencatatan buku register pasien manual di klinik pratama menjadi sistem terkomputerisasi yang rapi, cepat, dan akurat.

* **Untuk Petugas Pendaftaran:** Mempermudah pendataan pasien baru maupun lama, menghitung usia pasien secara otomatis, mencatat pemeriksaan (diagnosa & biaya), serta mencetak bukti kunjungan.
* **Untuk Kepala Klinik:** Menyajikan ringkasan kinerja dokter setiap bulan, grafik demografi pasien, daftar penyakit terbanyak, hingga laporan rata-rata pendapatan per spesialisasi dokter.

---

## ✨ Fitur Utama

| Modul | Fitur yang Tersedia |
| :--- | :--- |
| **📊 Dashboard** | Kartu ringkasan statistik klinik, tabel kinerja dokter bulanan, grafik komposisi pasien (L/P), grafik 5 diagnosa terbanyak, dan daftar dokter yang belum menangani pasien. |
| **🧑‍🤝‍🧑 Data Pasien** | Tambah, ubah, hapus, pencarian, dan paginasi data pasien; perhitungan **usia otomatis** & filter **Pasien Lansia (> 60 tahun)**; serta profil detail berisi linimasa riwayat berobat. |
| **🩺 Data Dokter** | Kelola data dokter, filter berdasarkan bidang spesialis, indikator dokter dengan **> 2 pasien berbeda**, serta proteksi agar dokter yang sudah memeriksa pasien tidak terhapus. |
| **📋 Kunjungan** | Pendaftaran pasien baru sekaligus kunjungan pertama dalam satu proses aman, koreksi diagnosa/biaya tanpa menghapus riwayat medis, dan cetak bukti kunjungan. |
| **💰 Laporan** | Laporan rata-rata biaya layanan per spesialisasi dokter dan daftar **Pasien Rutin (> 3 kali kunjungan dalam setahun)**. |

---

## 👥 Pembagian Tugas Kelompok

| Anggota | Peran & Modul | Tanggung Jawab Halaman |
| :--- | :--- | :--- |
| **Anggota 1** (`Fadhillah Muhammad Nur Hafiz`) | Dashboard & Laporan | `/dashboard`, `/laporan` (Grafik, Kinerja Dokter, Rata-rata Biaya, Pasien Rutin) |
| **Anggota 2** (`Rafif Edyna Zada Ramadhan`) | Master Pasien & Profil | `/pasien`, `/pasien/{id}` (CRUD Pasien, Hitung Usia & Lansia, Linimasa Kunjungan) |
| **Anggota 3** (`Akbar Wangsa Da Lama`) | Master Dokter & Kunjungan | `/dokter`, `/kunjungan` (CRUD Dokter, Filter Spesialis, Transaksi & Cetak Bukti) |

---

## 🚀 Cara Menjalankan Aplikasi di Lokal

Ikuti langkah berikut untuk menjalankan proyek dari awal:

1. **Clone Repositori**
   ```bash
   git clone <URL_REPOSITORI_GITHUB_KELOMPOK>
   cd siklinik
   ```

2. **Instal Dependensi**
   ```bash
   composer install
   ```

3. **Siapkan File Konfigurasi (`.env`)**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Impor Database (`db_klinik`)**
   * Buat database kosong di MySQL/MariaDB bernama `db_klinik`.
   * Impor file `database/01_schema_dan_data.sql` melalui phpMyAdmin atau MySQL CLI.
   * Lalu impor `database/02_tabel_log_kunjungan.sql` (tabel log koreksi kunjungan, dipakai halaman Kunjungan).
   * *(Jangan jalankan `php artisan migrate` agar struktur tabel inti tetap sesuai ketentuan).*

5. **Sesuaikan Pengaturan Database & Tanggal Acuan di `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_klinik
   DB_USERNAME=root
   DB_PASSWORD=

   # Mode Demo/Pengujian = 2026-11-13 | Mode Produksi = CURDATE
   KLINIK_TANGGAL_ACUAN=2026-11-13
   ```

6. **Jalankan Server**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses **`http://127.0.0.1:8000`**.

---

## 📌 Catatan Pengujian

* **Tanggal Acuan:** Secara bawaan diatur ke `2026-11-13` agar perhitungan usia pasien lansia dan laporan tahunan sesuai dengan data uji latihan.
* **Keamanan & Integritas Data:** Seluruh query laporan ditulis menggunakan *raw SQL* dengan *parameter binding* (tanpa *subquery*), dan rekam medis kunjungan tidak dapat dihapus secara permanen.
