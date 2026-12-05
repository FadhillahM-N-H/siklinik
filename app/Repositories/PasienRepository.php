<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class PasienRepository
{
    // Menyusun klausa WHERE + binding: filter lansia (Soal 4d) dan pencarian nama/ID
    private function susunFilter(bool $lansiaSaja, ?string $cari): array
    {
        $acuan = config('klinik.tanggal_acuan') ?? date('Y-m-d');
        $kondisi = [];
        $bindings = [];

        if ($lansiaSaja) {
            $kondisi[] = "TIMESTAMPDIFF(YEAR, tgl_lahir, ?) > 60";
            $bindings[] = $acuan;
        }

        if ($cari !== null && $cari !== '') {
            $pola = '%' . addcslashes($cari, '%_\\') . '%';
            $kondisi[] = "(nama LIKE ? OR id_pasien LIKE ?)";
            $bindings[] = $pola;
            $bindings[] = $pola;
        }

        $where = $kondisi ? ' WHERE ' . implode(' AND ', $kondisi) : '';

        return [$where, $bindings];
    }

    // Soal 4d - Jumlah pasien sesuai filter (untuk paginasi)
    public function hitung(bool $lansiaSaja = false, ?string $cari = null): int
    {
        [$where, $bindings] = $this->susunFilter($lansiaSaja, $cari);

        $hasil = DB::select("SELECT COUNT(*) AS total FROM pasien" . $where, $bindings);

        return (int) $hasil[0]->total;
    }

    // Soal 4d - Daftar pasien beserta usia (per halaman), opsional lansia (> 60 th) dan pencarian
    public function halaman(bool $lansiaSaja, ?string $cari, int $halaman, int $perHalaman = 10): array
    {
        $acuan = config('klinik.tanggal_acuan') ?? date('Y-m-d');
        [$where, $filterBindings] = $this->susunFilter($lansiaSaja, $cari);

        $sql = "SELECT id_pasien, nama, tgl_lahir, jenis_kelamin, alamat,
                       TIMESTAMPDIFF(YEAR, tgl_lahir, ?) AS usia
                FROM pasien" . $where . "
                ORDER BY id_pasien
                LIMIT ? OFFSET ?";

        $bindings = array_merge(
            [$acuan],
            $filterBindings,
            [$perHalaman, ($halaman - 1) * $perHalaman]
        );

        return DB::select($sql, $bindings);
    }
}