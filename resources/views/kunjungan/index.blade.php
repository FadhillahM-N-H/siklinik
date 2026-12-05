@extends('layouts.app')

@section('title', 'Kunjungan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Riwayat Kunjungan</h1>
    <a href="{{ route('kunjungan.create') }}" class="btn btn-sm btn-primary">
        <i class="bi bi-plus-lg"></i> Registrasi Kunjungan
    </a>
</div>

<form method="GET" action="{{ route('kunjungan.index') }}" class="row g-2 mb-3">
    <div class="col-sm-8 col-md-5">
        <input type="text" name="cari" value="{{ $cari }}"
               class="form-control form-control-sm" placeholder="Cari pasien, dokter, diagnosa, atau ID kunjungan...">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Cari</button>
        @if($cari !== '')
            <a href="{{ route('kunjungan.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th>
                <th>Diagnosa</th><th class="text-end">Biaya</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarKunjungan as $k)
                <tr>
                    <td>{{ $k->id_kunjungan }}</td>
                    <td>{{ \App\Helpers\FormatHelper::tanggal($k->tgl_kunjungan) }}</td>
                    <td><a href="{{ route('pasien.show', $k->id_pasien) }}" class="text-decoration-none">{{ $k->nama }}</a></td>
                    <td>{{ $k->nama_dokter }}</td>
                    <td>{{ $k->diagnosa }}</td>
                    <td class="text-end">{{ \App\Helpers\FormatHelper::rupiah($k->biaya) }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('kunjungan.edit', $k->id_kunjungan) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Koreksi
                        </a>
                        <a href="{{ route('kunjungan.cetak', $k->id_kunjungan) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-printer"></i> Cetak
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Tidak ada data kunjungan yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center">
    <small class="text-muted">
        Menampilkan {{ $daftarKunjungan->firstItem() ?? 0 }}–{{ $daftarKunjungan->lastItem() ?? 0 }}
        dari {{ $daftarKunjungan->total() }} kunjungan
    </small>
    {{ $daftarKunjungan->links('pagination::bootstrap-5') }}
</div>
<p class="small text-muted mt-2 mb-0">Rekam kunjungan tidak dapat dihapus, hanya dapat dikoreksi.</p>
@endsection
