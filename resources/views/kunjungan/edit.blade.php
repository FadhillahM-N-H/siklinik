@extends('layouts.app')

@section('title', 'Koreksi Kunjungan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Koreksi Kunjungan {{ $kunjungan->id_kunjungan }}</h1>
    <a href="{{ route('kunjungan.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<form method="POST" action="{{ route('kunjungan.update', $kunjungan->id_kunjungan) }}" class="card mb-4">
    @csrf
    @method('PUT')
    <div class="card-body">
        <p class="mb-3">
            <span class="text-muted small">Pasien</span><br>
            <strong>{{ $kunjungan->nama }}</strong> ({{ $kunjungan->id_pasien }})
        </p>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Dokter</label>
                <select name="id_dokter" class="form-select" required>
                    @foreach($daftarDokter as $d)
                        <option value="{{ $d->id_dokter }}" @selected(old('id_dokter', $kunjungan->id_dokter) === $d->id_dokter)>
                            {{ $d->nama_dokter }} ({{ $d->spesialis }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Kunjungan</label>
                <input type="date" name="tgl_kunjungan" value="{{ old('tgl_kunjungan', $kunjungan->tgl_kunjungan) }}"
                       max="{{ config('klinik.tanggal_acuan') }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Biaya (Rp)</label>
                <input type="number" name="biaya" value="{{ old('biaya', $kunjungan->biaya) }}" min="1" step="1" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label">Diagnosa</label>
                <input type="text" name="diagnosa" value="{{ old('diagnosa', $kunjungan->diagnosa) }}" maxlength="150" class="form-control" required>
            </div>
        </div>
        <p class="small text-muted mt-3 mb-0">Kunjungan tidak dapat dihapus. Setiap koreksi dicatat lengkap dengan waktunya.</p>
    </div>
    <div class="card-footer text-end">
        <a href="{{ route('kunjungan.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Koreksi</button>
    </div>
</form>

<h2 class="h5 mb-3">Riwayat Koreksi</h2>
<div class="table-responsive">
    <table class="table table-sm align-middle">
        <thead class="table-light">
            <tr><th>Waktu Koreksi</th><th>Tanggal</th><th>Diagnosa</th><th class="text-end">Biaya</th></tr>
        </thead>
        <tbody>
            @forelse($riwayatKoreksi as $c)
                <tr>
                    <td>{{ \App\Helpers\FormatHelper::tanggal($c->waktu_koreksi, 'd M Y H:i') }}</td>
                    <td>{{ \App\Helpers\FormatHelper::tanggal($c->tgl_lama) }} &rarr; {{ \App\Helpers\FormatHelper::tanggal($c->tgl_baru) }}</td>
                    <td>{{ $c->diagnosa_lama }} &rarr; {{ $c->diagnosa_baru }}</td>
                    <td class="text-end">{{ \App\Helpers\FormatHelper::rupiah($c->biaya_lama) }} &rarr; {{ \App\Helpers\FormatHelper::rupiah($c->biaya_baru) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Belum pernah dikoreksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
