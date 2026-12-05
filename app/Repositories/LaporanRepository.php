<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class LaporanRepository
{
    // Kartu Ringkasan Atas Dashboard
    public function getRingkasanDashboard(int $tahun, int $bulan): array
    {
        $totalPasien = DB::select("SELECT COUNT(id_pasien) AS total FROM pasien")[0]->total ?? 0;
        $totalDokter = DB::select("SELECT COUNT(id_dokter) AS total FROM dokter")[0]->total ?? 0;

        $kunjunganBulan = DB::select("
            SELECT COUNT(id_kunjungan) AS jumlah, COALESCE(SUM(biaya), 0) AS pendapatan
            FROM kunjungan
            WHERE YEAR(tgl_kunjungan) = ? AND MONTH(tgl_kunjungan) = ?
        ", [$tahun, $bulan])[0];

        return [
            'total_pasien'     => $totalPasien,
            'total_dokter'     => $totalDokter,
            'kunjungan_bulan'  => $kunjunganBulan->jumlah ?? 0,
            'pendapatan_bulan' => $kunjunganBulan->pendapatan ?? 0,
        ];
    }

    // Soal 4c: Kinerja dokter per bulan (jumlah kunjungan & total pendapatan)
    public function getKinerjaDokterBulanan(int $tahun, int $bulan): array
    {
        $sql = "
            SELECT d.id_dokter, d.nama_dokter, d.spesialis,
                   COUNT(k.id_kunjungan) AS jumlah_kunjungan,
                   SUM(k.biaya) AS total_pendapatan
            FROM dokter d
            INNER JOIN kunjungan k ON d.id_dokter = k.id_dokter
            WHERE YEAR(k.tgl_kunjungan) = ? AND MONTH(k.tgl_kunjungan) = ?
            GROUP BY d.id_dokter, d.nama_dokter, d.spesialis
            ORDER BY total_pendapatan DESC
        ";
        return DB::select($sql, [$tahun, $bulan]);
    }

    // Soal 4f: Komposisi pasien per jenis kelamin
    public function getKomposisiJenisKelamin(): array
    {
        $sql = "
            SELECT jenis_kelamin, COUNT(id_pasien) AS jumlah_pasien
            FROM pasien
            GROUP BY jenis_kelamin
        ";
        return DB::select($sql);
    }

    // Soal 4g: 5 diagnosa terbanyak
    public function getDiagnosaTerbanyak(): array
    {
        $sql = "
            SELECT diagnosa, COUNT(id_kunjungan) AS jumlah_kasus
            FROM kunjungan
            GROUP BY diagnosa
            ORDER BY jumlah_kasus DESC
            LIMIT 5
        ";
        return DB::select($sql);
    }

    // Soal 4i: Dokter yang belum pernah menangani pasien
    public function getDokterBelumAktif(): array
    {
        $sql = "
            SELECT d.id_dokter, d.nama_dokter, d.spesialis
            FROM dokter d
            LEFT JOIN kunjungan k ON d.id_dokter = k.id_dokter
            WHERE k.id_kunjungan IS NULL
        ";
        return DB::select($sql);
    }

        // Soal 4h: Rata-rata biaya per spesialis
    public function getRataRataBiayaSpesialis(): array
    {
        $sql = "
            SELECT d.spesialis,
                   COUNT(k.id_kunjungan) AS jumlah_kunjungan,
                   ROUND(AVG(k.biaya), 2) AS rata_rata_biaya
            FROM dokter d
            INNER JOIN kunjungan k ON d.id_dokter = k.id_dokter
            GROUP BY d.spesialis
            ORDER BY rata_rata_biaya DESC
        ";
        return DB::select($sql);
    }

    // Soal 4j: Pasien rutin (> 3 kunjungan pada tahun acuan)
    public function getPasienRutin(string $tanggalAcuan): array
    {
        $sql = "
            SELECT p.id_pasien, p.nama, p.jenis_kelamin,
                   COUNT(k.id_kunjungan) AS jumlah_kunjungan,
                   SUM(k.biaya) AS total_biaya
            FROM pasien p
            INNER JOIN kunjungan k ON p.id_pasien = k.id_pasien
            WHERE YEAR(k.tgl_kunjungan) = YEAR(?)
            GROUP BY p.id_pasien, p.nama, p.jenis_kelamin
            HAVING COUNT(k.id_kunjungan) > 3
            ORDER BY jumlah_kunjungan DESC
        ";
        return DB::select($sql, [$tanggalAcuan]);
    }
}