@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Data Pasien</h1>

<div class="mb-3">
    <a href="{{ route('pasien.index') }}"
       class="btn btn-sm {{ $lansia ? 'btn-outline-secondary' : 'btn-secondary' }}">Semua</a>
    <a href="{{ route('pasien.index', ['lansia' => 1]) }}"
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
                <tr><td colspan="6" class="text-center text-muted">Belum ada data pasien.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection