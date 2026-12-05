<?php

namespace App\Http\Controllers;

use App\Http\Requests\KunjunganRequest;
use App\Repositories\KunjunganRepository;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class KunjunganController extends Controller
{
    public function __construct(private KunjunganRepository $kunjungan) {}

    // Daftar riwayat kunjungan (tanpa tombol hapus: rekam medis hanya boleh dikoreksi)
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $perHalaman = 10;
        $halaman = max(1, (int) $request->query('page', 1));

        $total = $this->kunjungan->hitung($cari);
        $items = $this->kunjungan->halaman($cari, $halaman, $perHalaman);

        $daftarKunjungan = new LengthAwarePaginator($items, $total, $perHalaman, $halaman, [
            'path'  => $request->url(),
            'query' => $request->query(),
        ]);

        return view('kunjungan.index', compact('daftarKunjungan', 'cari'));
    }

    // Form registrasi: pasien lama (pilih) atau pasien baru (isi biodata langsung)
    public function create(Request $request)
    {
        $daftarPasien = $this->kunjungan->daftarPasien();
        $daftarDokter = $this->kunjungan->daftarDokter();
        $idPasien = (string) $request->query('id_pasien', '');

        return view('kunjungan.create', compact('daftarPasien', 'daftarDokter', 'idPasien'));
    }

    public function store(KunjunganRequest $request)
    {
        try {
            $hasil = $this->kunjungan->tambah($request->validated());
        } catch (QueryException $e) {
            return back()->withInput()
                ->with('error', 'Kunjungan gagal disimpan. Tidak ada data yang berubah, silakan coba lagi.');
        }

        $pesan = "Kunjungan {$hasil['id_kunjungan']} berhasil dicatat.";
        if ($hasil['pasien_baru']) {
            $pesan = "Pasien baru {$hasil['id_pasien']} didaftarkan dan kunjungan {$hasil['id_kunjungan']} berhasil dicatat.";
        }

        return redirect()->route('kunjungan.cetak', $hasil['id_kunjungan'])->with('success', $pesan);
    }

    public function edit(string $id)
    {
        $kunjungan = $this->kunjungan->temukan($id);

        if ($kunjungan === null) {
            return redirect()->route('kunjungan.index')
                ->with('error', "Kunjungan dengan ID {$id} tidak ditemukan.");
        }

        $daftarDokter = $this->kunjungan->daftarDokter();
        $riwayatKoreksi = $this->kunjungan->riwayatKoreksi($id);

        return view('kunjungan.edit', compact('kunjungan', 'daftarDokter', 'riwayatKoreksi'));
    }

    public function update(KunjunganRequest $request, string $id)
    {
        if ($this->kunjungan->temukan($id) === null) {
            return redirect()->route('kunjungan.index')
                ->with('error', "Kunjungan dengan ID {$id} tidak ditemukan.");
        }

        try {
            $this->kunjungan->ubah($id, $request->validated());
        } catch (QueryException $e) {
            return back()->withInput()
                ->with('error', 'Koreksi kunjungan gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->route('kunjungan.index')
            ->with('success', "Kunjungan {$id} berhasil dikoreksi.");
    }

    // Cetak bukti kunjungan
    public function cetak(string $id)
    {
        $kunjungan = $this->kunjungan->temukan($id);

        if ($kunjungan === null) {
            return redirect()->route('kunjungan.index')
                ->with('error', "Kunjungan dengan ID {$id} tidak ditemukan.");
        }

        $riwayatKoreksi = $this->kunjungan->riwayatKoreksi($id);
        $koreksiTerakhir = $riwayatKoreksi[0]->waktu_koreksi ?? null;

        return view('kunjungan.cetak', compact('kunjungan', 'koreksiTerakhir'));
    }
}
