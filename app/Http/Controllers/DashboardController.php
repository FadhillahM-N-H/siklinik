<?php

namespace App\Http\Controllers;

use App\Repositories\LaporanRepository;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, LaporanRepository $repo)
    {
        $periode = $request->input('periode', '2026-10');
        [$tahun, $bulan] = explode('-', $periode);

        $ringkasan         = $repo->getRingkasanDashboard((int) $tahun, (int) $bulan);
        $kinerjaDokter     = $repo->getKinerjaDokterBulanan((int) $tahun, (int) $bulan);
        $komposisiPasien   = $repo->getKomposisiJenisKelamin();
        $diagnosaTerbanyak = $repo->getDiagnosaTerbanyak();
        $dokterBelumAktif  = $repo->getDokterBelumAktif();

        return view('dashboard.index', compact(
            'periode',
            'ringkasan',
            'kinerjaDokter',
            'komposisiPasien',
            'diagnosaTerbanyak',
            'dokterBelumAktif'
        ));
    }
}