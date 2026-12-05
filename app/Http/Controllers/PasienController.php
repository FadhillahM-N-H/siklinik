<?php

namespace App\Http\Controllers;

use App\Repositories\PasienRepository;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function __construct(private PasienRepository $pasien) {}

    public function index(Request $request)
    {
        $lansia = $request->boolean('lansia');
        $daftarPasien = $this->pasien->semuaDenganUsia($lansia);

        return view('pasien.index', compact('daftarPasien', 'lansia'));
    }
}