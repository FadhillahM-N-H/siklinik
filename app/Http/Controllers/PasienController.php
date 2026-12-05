<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasienRequest;
use App\Repositories\PasienRepository;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PasienController extends Controller
{
    // Pasien rutin = berkunjung lebih dari 3 kali dalam tahun acuan (Soal 4j)
    private const BATAS_RUTIN = 3;

    public function __construct(private PasienRepository $pasien) {}

    public function index(Request $request)
    {
        $lansia = $request->boolean('lansia');
        $cari = trim((string) $request->query('cari', ''));
        $perHalaman = 10;
        $halaman = max(1, (int) $request->query('page', 1));

        $total = $this->pasien->hitung($lansia, $cari);
        $items = $this->pasien->halaman($lansia, $cari, $halaman, $perHalaman);

        $daftarPasien = new LengthAwarePaginator($items, $total, $perHalaman, $halaman, [
            'path'  => $request->url(),
            'query' => $request->query(),
        ]);

        return view('pasien.index', compact('daftarPasien', 'lansia', 'cari'));
    }

    public function show(string $id)
    {
        $pasien = $this->pasien->profil($id);

        if ($pasien === null) {
            return redirect()->route('pasien.index')
                ->with('error', "Pasien dengan ID {$id} tidak ditemukan.");
        }

        $kunjungan = $this->pasien->riwayatKunjungan($id);
        $ringkasan = $this->pasien->ringkasanTahunan($id);
        $rutin = (int) $ringkasan->jumlah_kunjungan > self::BATAS_RUTIN;
        $tahun = date('Y', strtotime(config('klinik.tanggal_acuan') ?? date('Y-m-d')));

        return view('pasien.show', compact('pasien', 'kunjungan', 'ringkasan', 'rutin', 'tahun'));
    }

    public function store(PasienRequest $request)
    {
        try {
            $id = $this->pasien->tambah($request->validated());
        } catch (QueryException $e) {
            return back()->withInput()
                ->with('error', 'Data pasien gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->route('pasien.index')
            ->with('success', "Pasien baru berhasil ditambahkan dengan ID {$id}.");
    }

    public function update(PasienRequest $request, string $id)
    {
        if ($this->pasien->temukan($id) === null) {
            return redirect()->route('pasien.index')
                ->with('error', "Pasien dengan ID {$id} tidak ditemukan.");
        }

        try {
            $this->pasien->ubah($id, $request->validated());
        } catch (QueryException $e) {
            return back()->withInput()
                ->with('error', 'Data pasien gagal diubah. Silakan coba lagi.');
        }

        return redirect()->route('pasien.index')
            ->with('success', "Data pasien {$id} berhasil diubah.");
    }

    public function destroy(string $id)
    {
        $pasien = $this->pasien->temukan($id);

        if ($pasien === null) {
            return redirect()->route('pasien.index')
                ->with('error', "Pasien dengan ID {$id} tidak ditemukan.");
        }

        try {
            $this->pasien->hapus($id);
        } catch (QueryException $e) {
            // SQLSTATE 23000 = pelanggaran integritas (foreign key): pasien masih punya kunjungan
            $kodeSql = $e->errorInfo[0] ?? (string) $e->getCode();

            if ($kodeSql === '23000') {
                return redirect()->route('pasien.index')
                    ->with('error', "Pasien {$pasien->nama} ({$id}) tidak dapat dihapus karena sudah memiliki riwayat kunjungan.");
            }

            return redirect()->route('pasien.index')
                ->with('error', 'Data pasien gagal dihapus. Silakan coba lagi.');
        }

        return redirect()->route('pasien.index')
            ->with('success', "Pasien {$pasien->nama} ({$id}) berhasil dihapus.");
    }
}