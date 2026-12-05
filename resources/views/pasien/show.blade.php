@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Profil Pasien</h1>
    <a href="{{ route('pasien.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
    </a>
</div>

{{-- Biodata --}}
<div class="card mb-4">
    <div class="card-body">
        <h2 class="h5 mb-3">
            {{ $pasien->nama }}
            @if($rutin)
                <span class="badge bg-success ms-2"><i class="bi bi-award"></i> Pasien Rutin</span>
            @endif
        </h2>
        <div class="row g-3">
            <div class="col-sm-6 col-md-3">
                <div class="text-muted small">ID Pasien</div>
                <div class="fw-semibold">{{ $pasien->id_pasien }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="text-muted small">Tanggal Lahir</div>
                <div class="fw-semibold">{{ \Carbon\Carbon::parse($pasien->tgl_lahir)->format('d/m/Y') }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="text-muted small">Usia</div>
                <div class="fw-semibold">{{ $pasien->usia }} th</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="text-muted small">Jenis Kelamin</div>
                <div class="fw-semibold">{{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
            </div>
            <div class="col-12">
                <div class="text-muted small">Alamat</div>
                <div class="fw-semibold">{{ $pasien->alamat }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Ringkasan tahun acuan (Soal 4j) --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Kunjungan tahun {{ $tahun }}</div>
                <div class="h4 mb-0">{{ $ringkasan->jumlah_kunjungan }} kunjungan</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="text-muted small">Total biaya berobat tahun {{ $tahun }}</div>
                <div class="h4 mb-0">Rp{{ number_format($ringkasan->total_biaya, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>
<p class="small text-muted mb-4">
    Pasien Rutin = berkunjung lebih dari 3 kali dalam tahun {{ $tahun }}.
    @if(!$rutin)
        Pasien ini belum memenuhi syarat tersebut.
    @endif
</p>

{{-- Linimasa kunjungan --}}
<h2 class="h5 mb-3">Linimasa Riwayat Kunjungan</h2>

@forelse($kunjungan as $k)
    <div class="d-flex mb-3">
        <div class="me-3 text-center" style="width: 110px;">
            <div class="fw-semibold">{{ \Carbon\Carbon::parse($k->tgl_kunjungan)->format('d/m/Y') }}</div>
            <small class="text-muted">{{ $k->id_kunjungan }}</small>
        </div>
        <div class="border-start border-3 border-danger ps-3 flex-grow-1">
            <div class="card">
                <div class="card-body py-2">
                    <div class="fw-semibold">{{ $k->diagnosa }}</div>
                    <div class="small text-muted">
                        {{ $k->nama_dokter }} ({{ $k->spesialis }})
                    </div>
                    <div class="small mt-1">Biaya: Rp{{ number_format($k->biaya, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-light border text-muted">Pasien ini belum memiliki riwayat kunjungan.</div>
@endforelse
@endsection