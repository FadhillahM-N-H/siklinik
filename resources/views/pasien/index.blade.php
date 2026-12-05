@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Data Pasien</h1>

<form method="GET" action="{{ route('pasien.index') }}" class="row g-2 mb-3">
    @if($lansia)
        <input type="hidden" name="lansia" value="1">
    @endif
    <div class="col-sm-6 col-md-4">
        <input type="text" name="cari" value="{{ $cari }}"
               class="form-control form-control-sm" placeholder="Cari nama atau ID pasien...">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Cari</button>
        @if($cari !== '')
            <a href="{{ route('pasien.index', ['lansia' => $lansia ? 1 : null]) }}"
               class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="mb-3">
    <a href="{{ route('pasien.index', ['cari' => $cari ?: null]) }}"
       class="btn btn-sm {{ $lansia ? 'btn-outline-secondary' : 'btn-secondary' }}">Semua</a>
    <a href="{{ route('pasien.index', ['lansia' => 1, 'cari' => $cari ?: null]) }}"
       class="btn btn-sm {{ $lansia ? 'btn-secondary' : 'btn-outline-secondary' }}">Pasien Lansia (&gt; 60 th)</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th><th>Nama</th><th>Tgl Lahir</th>
                <th>JK</th><th>Usia</th><th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarPasien as $p)
                <tr>
                    <td>{{ $p->id_pasien }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tgl_lahir)->format('d/m/Y') }}</td>
                    <td>{{ $p->jenis_kelamin }}</td>
                    <td>{{ $p->usia }} th</td>
                    <td>{{ $p->alamat }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Tidak ada data pasien yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center">
    <small class="text-muted">
        Menampilkan {{ $daftarPasien->firstItem() ?? 0 }}–{{ $daftarPasien->lastItem() ?? 0 }}
        dari {{ $daftarPasien->total() }} pasien
    </small>
    {{ $daftarPasien->links('pagination::bootstrap-5') }}
</div>
@endsection