<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasienRequest;
use App\Repositories\PasienRepository;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PasienController extends Controller
{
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
}