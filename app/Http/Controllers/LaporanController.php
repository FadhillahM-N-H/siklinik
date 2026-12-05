<?php

namespace App\Http\Controllers;

use App\Repositories\LaporanRepository;

class LaporanController extends Controller
{
    public function index(LaporanRepository $repo)
    {
        $tanggalAcuan      = config('klinik.tanggal_acuan');
        $biayaPerSpesialis = $repo->getRataRataBiayaSpesialis();
        $pasienRutin       = $repo->getPasienRutin($tanggalAcuan);

        return view('laporan.index', compact(
            'tanggalAcuan',
            'biayaPerSpesialis',
            'pasienRutin'
        ));
    }
}