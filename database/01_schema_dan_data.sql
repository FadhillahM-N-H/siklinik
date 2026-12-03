-- ==========================================================
-- 01_schema_dan_data.sql
-- Basis Data: db_klinik (Studi Kasus 4: SiKlinik)
-- ==========================================================

CREATE DATABASE IF NOT EXISTS db_klinik;
USE db_klinik;

-- Hapus tabel jika sudah ada (urutan anak ke induk)
DROP TABLE IF EXISTS kunjungan;
DROP TABLE IF EXISTS dokter;
DROP TABLE IF EXISTS pasien;

-- 1. Tabel Master Pasien
CREATE TABLE pasien (
    id_pasien VARCHAR(10) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    tgl_lahir DATE NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    alamat VARCHAR(200) NOT NULL
);

-- 2. Tabel Master Dokter
CREATE TABLE dokter (
    id_dokter VARCHAR(10) PRIMARY KEY,
    nama_dokter VARCHAR(100) NOT NULL,
    spesialis VARCHAR(50) NOT NULL
);

-- 3. Tabel Transaksi Kunjungan
CREATE TABLE kunjungan (
    id_kunjungan VARCHAR(10) PRIMARY KEY,
    id_pasien VARCHAR(10) NOT NULL,
    id_dokter VARCHAR(10) NOT NULL,
    tgl_kunjungan DATE NOT NULL,
    diagnosa VARCHAR(150) NOT NULL,
    biaya INT NOT NULL,
    CONSTRAINT fk_kunjungan_pasien FOREIGN KEY (id_pasien) REFERENCES pasien(id_pasien),
    CONSTRAINT fk_kunjungan_dokter FOREIGN KEY (id_dokter) REFERENCES dokter(id_dokter)
);

-- ==========================================================
-- DATA AWAL (Diselaraskan dengan Wireframe & Lembar Pengujian)
-- ==========================================================

-- Data Pasien (6 pasien: 3 Laki-laki, 3 Perempuan; 2 Lansia > 60 th per 2026-11-13)
INSERT INTO pasien (id_pasien, nama, tgl_lahir, jenis_kelamin, alamat) VALUES
('P001', 'Budi Santoso', '1985-04-12', 'L', 'Jl. Pahlawan 10'),
('P002', 'Ani Suryani', '1958-03-20', 'P', 'Jl. Melati No. 15'),
('P003', 'Raka Aditya', '2019-07-08', 'L', 'Jl. Anggrek No. 22'),
('P004', 'Sri Wahyuni', '1962-09-14', 'P', 'Jl. Kenanga No. 5'),
('P005', 'Kevin Halim', '1995-01-30', 'L', 'Jl. Mawar No. 8'),
('P006', 'Putri Ayu', '2021-06-11', 'P', 'Jl. Dahlia No. 12');

-- Data Dokter (4 dokter: 3 aktif, 1 belum menangani pasien)
INSERT INTO dokter (id_dokter, nama_dokter, spesialis) VALUES
('D001', 'dr. Arif Hidayat', 'Umum'),
('D002', 'dr. Sinta Wulandari, Sp.A', 'Anak'),
('D003', 'dr. Teguh Prakoso, Sp.PD', 'Penyakit Dalam'),
('D004', 'dr. Laras Ayu, Sp.KK', 'Kulit');

-- Data Kunjungan (Total 11 kunjungan: 5 di Okt 2026, 6 di bulan lainnya)
INSERT INTO kunjungan (id_kunjungan, id_pasien, id_dokter, tgl_kunjungan, diagnosa, biaya) VALUES
-- Riwayat Budi Santoso (P001) - 4 kunjungan di 2026 (Pasien Rutin)
('K001', 'P001', 'D001', '2026-02-10', 'ISPA', 150000),
('K002', 'P001', 'D003', '2026-05-18', 'Hipertensi', 350000),
('K003', 'P001', 'D003', '2026-08-22', 'Diabetes Melitus', 350000),
('K004', 'P001', 'D001', '2026-10-05', 'ISPA', 150000),

-- Kunjungan lain di Oktober 2026 (Total Okt 2026 = 5 kunjungan, Rp1.250.000)
('K005', 'P002', 'D003', '2026-10-10', 'Hipertensi', 375000),
('K006', 'P004', 'D003', '2026-10-15', 'Diabetes Melitus', 375000),
('K007', 'P003', 'D002', '2026-10-20', 'Demam', 200000),
('K008', 'P005', 'D001', '2026-10-25', 'Gastritis', 150000),

-- Kunjungan tambahan agar 5 diagnosa terbanyak & pasien unik > 2 terpenuhi
('K009', 'P006', 'D002', '2026-06-12', 'Demam', 200000),
('K010', 'P002', 'D001', '2026-07-19', 'ISPA', 150000),
('K011', 'P004', 'D003', '2026-09-03', 'Hipertensi', 350000);