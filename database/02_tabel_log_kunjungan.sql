-- ==========================================================
-- 02_tabel_log_kunjungan.sql
-- Tabel pendukung pencatatan koreksi kunjungan (Anggota 3).
-- Bukan perubahan skema tiga tabel inti. Impor SETELAH 01_schema_dan_data.sql.
-- Sengaja tanpa FOREIGN KEY agar 01_schema_dan_data.sql tetap bisa diimpor ulang
-- (DROP TABLE kunjungan tidak terhalang tabel log).
-- ==========================================================
USE db_klinik;

DROP TABLE IF EXISTS kunjungan_log;

CREATE TABLE kunjungan_log (
    id_log        INT AUTO_INCREMENT PRIMARY KEY,
    id_kunjungan  VARCHAR(10) NOT NULL,
    id_dokter_lama VARCHAR(10),
    id_dokter_baru VARCHAR(10),
    tgl_lama      DATE,
    tgl_baru      DATE,
    diagnosa_lama VARCHAR(150),
    diagnosa_baru VARCHAR(150),
    biaya_lama    INT,
    biaya_baru    INT,
    waktu_koreksi TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_log_kunjungan (id_kunjungan)
);
