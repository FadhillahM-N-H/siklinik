<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class PasienRepository
{
    // Soal 4d - Daftar pasien beserta usia; opsional hanya lansia (usia > 60 tahun)
    public function semuaDenganUsia(bool $lansiaSaja = false): array
    {
        $acuan = config('klinik.tanggal_acuan') ?? date('Y-m-d');

        $sql = "SELECT id_pasien, nama, tgl_lahir, jenis_kelamin, alamat,
                       TIMESTAMPDIFF(YEAR, tgl_lahir, ?) AS usia
                FROM pasien";
        $bindings = [$acuan];

        if ($lansiaSaja) {
            $sql .= " WHERE TIMESTAMPDIFF(YEAR, tgl_lahir, ?) > 60";
            $bindings[] = $acuan;
        }

        $sql .= " ORDER BY id_pasien";

        return DB::select($sql, $bindings);
    }
}