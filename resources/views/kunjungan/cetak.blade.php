@extends('layouts.app')

@section('title', 'Bukti Kunjungan')

@section('content')
<style>
    @media print {
        .navbar, aside, .no-print, .alert { display: none !important; }
        main { width: 100% !important; flex: 0 0 100% !important; max-width: 100% !important; }
        body { background: #fff !important; }
        .card { border: none !important; }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h1 class="h3 mb-0">Bukti Kunjungan</h1>
    <div>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button type="button" class="btn btn-sm btn-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>
</div>

<div class="card" style="max-width: 640px;">
    <div class="card-body">
        <div class="text-center mb-3">
            <h2 class="h4 mb-0">SiKlinik</h2>
            <small class="text-muted">Bukti Kunjungan Pasien</small>
        </div>
        <table class="table table-borderless table-sm mb-3">
            <tr><th style="width: 35%;">No. Kunjungan</th><td>{{ $kunjungan->id_kunjungan }}</td></tr>
            <tr><th>Tanggal</th><td>{{ \App\Helpers\FormatHelper::tanggal($kunjungan->tgl_kunjungan) }}</td></tr>
            <tr><th>Pasien</th><td>{{ $kunjungan->nama }} ({{ $kunjungan->id_pasien }})</td></tr>
            <tr><th>Dokter</th><td>{{ $kunjungan->nama_dokter }} - {{ $kunjungan->spesialis }}</td></tr>
            <tr><th>Diagnosa</th><td>{{ $kunjungan->diagnosa }}</td></tr>
            <tr><th>Biaya</th><td class="fw-bold">{{ \App\Helpers\FormatHelper::rupiah($kunjungan->biaya) }}</td></tr>
        </table>
        @if($koreksiTerakhir)
            <p class="small text-muted mb-0">Data ini telah dikoreksi terakhir pada {{ \App\Helpers\FormatHelper::tanggal($koreksiTerakhir, 'd M Y H:i') }}.</p>
        @endif
    </div>
</div>
@endsection
