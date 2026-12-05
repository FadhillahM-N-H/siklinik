<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class DokterRepository
{
    // Menyusun klausa WHERE + binding: pencarian nama/ID dan filter spesialis (Soal 4a)
    private function susunFilter(?string $cari, ?string $spesialis): array
    {
        $kondisi = [];
        $bindings = [];

        if ($cari !== null && $cari !== '') {
            $pola = '%' . addcslashes($cari, '%_\\') . '%';
            $kondisi[] = "(d.nama_dokter LIKE ? OR d.id_dokter LIKE ?)";
            $bindings[] = $pola;
            $bindings[] = $pola;
        }

        if ($spesialis !== null && $spesialis !== '') {
            $kondisi[] = "d.spesialis = ?";
            $bindings[] = $spesialis;
        }

        $where = $kondisi ? ' WHERE ' . implode(' AND ', $kondisi) : '';

        return [$where, $bindings];
    }

    // Soal 4a - Jumlah dokter sesuai filter (untuk paginasi).
    // Soal 4e - Jika $aktifSaja, hanya dokter dengan > 2 pasien berbeda (tanpa subquery:
    //           baris hasil HAVING dihitung di PHP).
    public function hitung(?string $cari = null, ?string $spesialis = null, bool $aktifSaja = false): int
    {
        [$where, $bindings] = $this->susunFilter($cari, $spesialis);

        if ($aktifSaja) {
            $hasil = DB::select(
                "SELECT d.id_dokter
                 FROM dokter d
                 INNER JOIN kunjungan k ON d.id_dokter = k.id_dokter" . $where . "
                 GROUP BY d.id_dokter
                 HAVING COUNT(DISTINCT k.id_pasien) > 2",
                $bindings
            );

            return count($hasil);
        }

        $hasil = DB::select("SELECT COUNT(*) AS total FROM dokter d" . $where, $bindings);

        return (int) $hasil[0]->total;
    }

    // Soal 4a - Daftar dokter (pencarian + filter spesialis), per halaman
    // Soal 4e - jumlah_pasien = COUNT(DISTINCT id_pasien); HAVING > 2 bila filter dokter aktif
    // Soal 4i - LEFT JOIN dokter-kunjungan: jumlah_kunjungan = 0 -> 'Belum Pernah Menangani'
    public function halaman(?string $cari, ?string $spesialis, bool $aktifSaja, int $halaman, int $perHalaman = 10): array
    {
        [$where, $bindings] = $this->susunFilter($cari, $spesialis);

        $sql = "SELECT d.id_dokter, d.nama_dokter, d.spesialis,
                       COUNT(DISTINCT k.id_pasien) AS jumlah_pasien,
                       COUNT(k.id_kunjungan) AS jumlah_kunjungan
                FROM dokter d
                LEFT JOIN kunjungan k ON d.id_dokter = k.id_dokter" . $where . "
                GROUP BY d.id_dokter, d.nama_dokter, d.spesialis";

        if ($aktifSaja) {
            $sql .= " HAVING COUNT(DISTINCT k.id_pasien) > 2";
        }

        $sql .= " ORDER BY d.id_dokter LIMIT ? OFFSET ?";

        $bindings[] = $perHalaman;
        $bindings[] = ($halaman - 1) * $perHalaman;

        return DB::select($sql, $bindings);
    }

    // Soal 4a - Daftar bidang spesialis untuk dropdown filter
    public function daftarSpesialis(): array
    {
        return DB::select("SELECT DISTINCT spesialis FROM dokter ORDER BY spesialis");
    }

    // CRUD Dokter - Ambil satu dokter berdasarkan ID (null jika tidak ada)
    public function temukan(string $id): ?object
    {
        $hasil = DB::select(
            "SELECT id_dokter, nama_dokter, spesialis FROM dokter WHERE id_dokter = ?",
            [$id]
        );

        return $hasil[0] ?? null;
    }

    // CRUD Dokter - Tambah dokter baru dengan ID otomatis (D001, D002, dst.), dalam satu transaksi
    public function tambah(array $data): string
    {
        DB::beginTransaction();

        try {
            $hasil = DB::select(
                "SELECT MAX(CAST(SUBSTRING(id_dokter, 2) AS UNSIGNED)) AS maks FROM dokter FOR UPDATE"
            );
            $nomor = ((int) ($hasil[0]->maks ?? 0)) + 1;
            $id = 'D' . str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);

            DB::insert(
                "INSERT INTO dokter (id_dokter, nama_dokter, spesialis) VALUES (?, ?, ?)",
                [$id, $data['nama_dokter'], $data['spesialis']]
            );

            DB::commit();

            return $id;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    // CRUD Dokter - Ubah data dokter (ID tidak bisa diubah)
    public function ubah(string $id, array $data): void
    {
        DB::update(
            "UPDATE dokter SET nama_dokter = ?, spesialis = ? WHERE id_dokter = ?",
            [$data['nama_dokter'], $data['spesialis'], $id]
        );
    }

    // CRUD Dokter - Hapus dokter; gagal dengan QueryException (SQLSTATE 23000) jika masih punya kunjungan
    public function hapus(string $id): void
    {
        DB::delete("DELETE FROM dokter WHERE id_dokter = ?", [$id]);
    }
}
