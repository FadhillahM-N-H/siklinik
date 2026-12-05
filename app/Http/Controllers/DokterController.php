<?php

namespace App\Http\Controllers;

use App\Http\Requests\DokterRequest;
use App\Repositories\DokterRepository;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class DokterController extends Controller
{
    public function __construct(private DokterRepository $dokter) {}

    // Soal 4a (cari + filter spesialis), 4e (dokter aktif > 2 pasien berbeda), 4i (belum pernah menangani)
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $spesialis = trim((string) $request->query('spesialis', ''));
        $aktif = $request->boolean('aktif');
        $perHalaman = 10;
        $halaman = max(1, (int) $request->query('page', 1));

        $total = $this->dokter->hitung($cari, $spesialis, $aktif);
        $items = $this->dokter->halaman($cari, $spesialis, $aktif, $halaman, $perHalaman);

        $daftarDokter = new LengthAwarePaginator($items, $total, $perHalaman, $halaman, [
            'path'  => $request->url(),
            'query' => $request->query(),
        ]);

        $daftarSpesialis = $this->dokter->daftarSpesialis();

        return view('dokter.index', compact('daftarDokter', 'daftarSpesialis', 'cari', 'spesialis', 'aktif'));
    }

    public function store(DokterRequest $request)
    {
        try {
            $id = $this->dokter->tambah($request->validated());
        } catch (QueryException $e) {
            return back()->withInput()
                ->with('error', 'Data dokter gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->route('dokter.index')
            ->with('success', "Dokter baru berhasil ditambahkan dengan ID {$id}.");
    }

    public function update(DokterRequest $request, string $id)
    {
        if ($this->dokter->temukan($id) === null) {
            return redirect()->route('dokter.index')
                ->with('error', "Dokter dengan ID {$id} tidak ditemukan.");
        }

        try {
            $this->dokter->ubah($id, $request->validated());
        } catch (QueryException $e) {
            return back()->withInput()
                ->with('error', 'Data dokter gagal diubah. Silakan coba lagi.');
        }

        return redirect()->route('dokter.index')
            ->with('success', "Data dokter {$id} berhasil diubah.");
    }

    public function destroy(string $id)
    {
        $dokter = $this->dokter->temukan($id);

        if ($dokter === null) {
            return redirect()->route('dokter.index')
                ->with('error', "Dokter dengan ID {$id} tidak ditemukan.");
        }

        try {
            $this->dokter->hapus($id);
        } catch (QueryException $e) {
            // SQLSTATE 23000 = pelanggaran integritas (foreign key): dokter masih punya kunjungan
            $kodeSql = $e->errorInfo[0] ?? (string) $e->getCode();

            if ($kodeSql === '23000') {
                return redirect()->route('dokter.index')
                    ->with('error', "{$dokter->nama_dokter} ({$id}) tidak dapat dihapus karena sudah memiliki riwayat kunjungan pasien.");
            }

            return redirect()->route('dokter.index')
                ->with('error', 'Data dokter gagal dihapus. Silakan coba lagi.');
        }

        return redirect()->route('dokter.index')
            ->with('success', "{$dokter->nama_dokter} ({$id}) berhasil dihapus.");
    }
}
