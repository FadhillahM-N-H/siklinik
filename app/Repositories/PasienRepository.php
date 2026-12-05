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

    // CRUD Pasien - Ambil satu pasien berdasarkan ID (null jika tidak ada)
    public function temukan(string $id): ?object
    {
        $hasil = DB::select(
            "SELECT id_pasien, nama, tgl_lahir, jenis_kelamin, alamat
             FROM pasien WHERE id_pasien = ?",
            [$id]
        );

        return $hasil[0] ?? null;
    }

    // Soal 4b - Biodata pasien beserta usia terhadap tanggal acuan (null jika tidak ada)
    public function profil(string $id): ?object
    {
        $acuan = config('klinik.tanggal_acuan') ?? date('Y-m-d');

        $hasil = DB::select(
            "SELECT id_pasien, nama, tgl_lahir, jenis_kelamin, alamat,
                    TIMESTAMPDIFF(YEAR, tgl_lahir, ?) AS usia
             FROM pasien
             WHERE id_pasien = ?",
            [$acuan, $id]
        );

        return $hasil[0] ?? null;
    }

    // Soal 4b - Linimasa riwayat kunjungan pasien (INNER JOIN kunjungan-dokter), terbaru di atas
    public function riwayatKunjungan(string $id): array
    {
        return DB::select(
            "SELECT k.id_kunjungan, k.tgl_kunjungan, d.nama_dokter, d.spesialis,
                    k.diagnosa, k.biaya
             FROM kunjungan k
             INNER JOIN dokter d ON k.id_dokter = d.id_dokter
             WHERE k.id_pasien = ?
             ORDER BY k.tgl_kunjungan DESC, k.id_kunjungan DESC",
            [$id]
        );
    }

    // Soal 4j - Ringkasan kunjungan dan total biaya satu pasien pada tahun acuan
    // (LEFT JOIN supaya pasien tanpa kunjungan tetap menghasilkan baris bernilai 0;
    //  status "Pasien Rutin" ditentukan di controller: jumlah_kunjungan > 3)
    public function ringkasanTahunan(string $id): object
    {
        $acuan = config('klinik.tanggal_acuan') ?? date('Y-m-d');

        $hasil = DB::select(
            "SELECT p.id_pasien,
                    COUNT(k.id_kunjungan) AS jumlah_kunjungan,
                    COALESCE(SUM(k.biaya), 0) AS total_biaya
             FROM pasien p
             LEFT JOIN kunjungan k
                    ON k.id_pasien = p.id_pasien
                   AND YEAR(k.tgl_kunjungan) = YEAR(?)
             WHERE p.id_pasien = ?
             GROUP BY p.id_pasien",
            [$acuan, $id]
        );

        return $hasil[0] ?? (object) ['id_pasien' => $id, 'jumlah_kunjungan' => 0, 'total_biaya' => 0];
    }

    // CRUD Pasien - Tambah pasien baru dengan ID otomatis (P001, P002, dst.), dalam satu transaksi
    public function tambah(array $data): string
    {
        DB::beginTransaction();

        try {
            $hasil = DB::select(
                "SELECT MAX(CAST(SUBSTRING(id_pasien, 2) AS UNSIGNED)) AS maks FROM pasien FOR UPDATE"
            );
            $nomor = ((int) ($hasil[0]->maks ?? 0)) + 1;
            $id = 'P' . str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);

            DB::insert(
                "INSERT INTO pasien (id_pasien, nama, tgl_lahir, jenis_kelamin, alamat)
                 VALUES (?, ?, ?, ?, ?)",
                [$id, $data['nama'], $data['tgl_lahir'], $data['jenis_kelamin'], $data['alamat']]
            );

            DB::commit();

            return $id;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    // CRUD Pasien - Ubah data pasien (ID tidak bisa diubah)
    public function ubah(string $id, array $data): void
    {
        DB::update(
            "UPDATE pasien
             SET nama = ?, tgl_lahir = ?, jenis_kelamin = ?, alamat = ?
             WHERE id_pasien = ?",
            [$data['nama'], $data['tgl_lahir'], $data['jenis_kelamin'], $data['alamat'], $id]
        );
    }

    // CRUD Pasien - Hapus pasien; gagal dengan QueryException (SQLSTATE 23000) jika masih punya kunjungan
    public function hapus(string $id): void
    {
        DB::delete("DELETE FROM pasien WHERE id_pasien = ?", [$id]);
    }
}