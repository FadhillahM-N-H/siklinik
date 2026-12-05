<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class KunjunganRepository
{
    public function __construct(private PasienRepository $pasien) {}

    // Menyusun klausa WHERE + binding untuk pencarian pasien / dokter / diagnosa / ID kunjungan
    private function susunFilter(?string $cari): array
    {
        if ($cari === null || $cari === '') {
            return ['', []];
        }

        $pola = '%' . addcslashes($cari, '%_\\') . '%';

        return [
            " WHERE (p.nama LIKE ? OR d.nama_dokter LIKE ? OR k.diagnosa LIKE ? OR k.id_kunjungan LIKE ?)",
            [$pola, $pola, $pola, $pola],
        ];
    }

    // Daftar Kunjungan - Jumlah kunjungan sesuai pencarian (untuk paginasi)
    public function hitung(?string $cari = null): int
    {
        [$where, $bindings] = $this->susunFilter($cari);

        $hasil = DB::select(
            "SELECT COUNT(*) AS total
             FROM kunjungan k
             INNER JOIN pasien p ON k.id_pasien = p.id_pasien
             INNER JOIN dokter d ON k.id_dokter = d.id_dokter" . $where,
            $bindings
        );

        return (int) $hasil[0]->total;
    }

    // Daftar Kunjungan - Riwayat kunjungan per halaman, terbaru di atas
    public function halaman(?string $cari, int $halaman, int $perHalaman = 10): array
    {
        [$where, $bindings] = $this->susunFilter($cari);

        $bindings[] = $perHalaman;
        $bindings[] = ($halaman - 1) * $perHalaman;

        return DB::select(
            "SELECT k.id_kunjungan, k.tgl_kunjungan, k.diagnosa, k.biaya,
                    p.id_pasien, p.nama, d.id_dokter, d.nama_dokter, d.spesialis
             FROM kunjungan k
             INNER JOIN pasien p ON k.id_pasien = p.id_pasien
             INNER JOIN dokter d ON k.id_dokter = d.id_dokter" . $where . "
             ORDER BY k.tgl_kunjungan DESC, k.id_kunjungan DESC
             LIMIT ? OFFSET ?",
            $bindings
        );
    }

    // Ambil satu kunjungan lengkap dengan nama pasien & dokter (null jika tidak ada)
    public function temukan(string $id): ?object
    {
        $hasil = DB::select(
            "SELECT k.id_kunjungan, k.id_pasien, k.id_dokter, k.tgl_kunjungan, k.diagnosa, k.biaya,
                    p.nama, p.tgl_lahir, p.jenis_kelamin, p.alamat,
                    d.nama_dokter, d.spesialis
             FROM kunjungan k
             INNER JOIN pasien p ON k.id_pasien = p.id_pasien
             INNER JOIN dokter d ON k.id_dokter = d.id_dokter
             WHERE k.id_kunjungan = ?",
            [$id]
        );

        return $hasil[0] ?? null;
    }

    // Dropdown form registrasi - pasien lama
    public function daftarPasien(): array
    {
        return DB::select("SELECT id_pasien, nama FROM pasien ORDER BY nama");
    }

    // Dropdown form registrasi/koreksi - dokter
    public function daftarDokter(): array
    {
        return DB::select("SELECT id_dokter, nama_dokter, spesialis FROM dokter ORDER BY nama_dokter");
    }

    // Registrasi Kunjungan - dalam SATU transaksi: (jika pasien baru) INSERT pasien, lalu INSERT kunjungan.
    // ID kunjungan otomatis (K001, K002, dst.). Mengembalikan [id_kunjungan, id_pasien, pasien_baru].
    public function tambah(array $data): array
    {
        $baru = ($data['mode_pasien'] ?? 'lama') === 'baru';

        DB::beginTransaction();

        try {
            $idPasien = $baru
                ? $this->pasien->tambah([
                    'nama'          => $data['nama'],
                    'tgl_lahir'     => $data['tgl_lahir'],
                    'jenis_kelamin' => $data['jenis_kelamin'],
                    'alamat'        => $data['alamat'],
                ])
                : $data['id_pasien'];

            $hasil = DB::select(
                "SELECT MAX(CAST(SUBSTRING(id_kunjungan, 2) AS UNSIGNED)) AS maks FROM kunjungan FOR UPDATE"
            );
            $nomor = ((int) ($hasil[0]->maks ?? 0)) + 1;
            $idKunjungan = 'K' . str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);

            DB::insert(
                "INSERT INTO kunjungan (id_kunjungan, id_pasien, id_dokter, tgl_kunjungan, diagnosa, biaya)
                 VALUES (?, ?, ?, ?, ?, ?)",
                [$idKunjungan, $idPasien, $data['id_dokter'], $data['tgl_kunjungan'], $data['diagnosa'], $data['biaya']]
            );

            DB::commit();

            return ['id_kunjungan' => $idKunjungan, 'id_pasien' => $idPasien, 'pasien_baru' => $baru];
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    // Koreksi Kunjungan (tanpa hapus) - UPDATE + catat nilai lama/baru beserta waktu koreksi ke kunjungan_log
    public function ubah(string $id, array $data): void
    {
        DB::beginTransaction();

        try {
            $lama = DB::select(
                "SELECT id_dokter, tgl_kunjungan, diagnosa, biaya FROM kunjungan WHERE id_kunjungan = ? FOR UPDATE",
                [$id]
            )[0];

            DB::update(
                "UPDATE kunjungan
                 SET id_dokter = ?, tgl_kunjungan = ?, diagnosa = ?, biaya = ?
                 WHERE id_kunjungan = ?",
                [$data['id_dokter'], $data['tgl_kunjungan'], $data['diagnosa'], $data['biaya'], $id]
            );

            DB::insert(
                "INSERT INTO kunjungan_log
                    (id_kunjungan, id_dokter_lama, id_dokter_baru, tgl_lama, tgl_baru,
                     diagnosa_lama, diagnosa_baru, biaya_lama, biaya_baru)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $id, $lama->id_dokter, $data['id_dokter'], $lama->tgl_kunjungan, $data['tgl_kunjungan'],
                    $lama->diagnosa, $data['diagnosa'], $lama->biaya, $data['biaya'],
                ]
            );

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    // Riwayat koreksi satu kunjungan, terbaru di atas
    public function riwayatKoreksi(string $id): array
    {
        return DB::select(
            "SELECT waktu_koreksi, tgl_lama, tgl_baru, diagnosa_lama, diagnosa_baru, biaya_lama, biaya_baru
             FROM kunjungan_log
             WHERE id_kunjungan = ?
             ORDER BY id_log DESC",
            [$id]
        );
    }
}
