@extends('layouts.app')

@section('title', 'Laporan Klinik')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-0">Laporan Keuangan & Kunjungan</h3>
    <small class="text-muted">Data dihitung berdasarkan tanggal acuan: {{ \App\Helpers\FormatHelper::tanggal($tanggalAcuan) }}</small>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>Rata-rata Biaya Pemeriksaan per Spesialis</span>
                <span class="badge bg-danger">Soal 4h</span>
            </div>
            <div class="card-body">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Spesialis</th>
                            <th class="text-center">Total Kunjungan</th>
                            <th class="text-end">Rata-rata Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($biayaPerSpesialis as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row->spesialis }}</td>
                                <td class="text-center">{{ $row->jumlah_kunjungan }}</td>
                                <td class="text-end fw-bold text-success">{{ \App\Helpers\FormatHelper::rupiah($row->rata_rata_biaya) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada data transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>Daftar Pasien Rutin (&gt; 3 Kunjungan / Tahun {{ date('Y', strtotime($tanggalAcuan)) }})</span>
                <span class="badge bg-danger">Soal 4j</span>
            </div>
            <div class="card-body">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama Pasien</th>
                            <th class="text-center">Kunjungan</th>
                            <th class="text-end">Total Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pasienRutin as $p)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $p->id_pasien }}</span></td>
                                <td class="fw-semibold">{{ $p->nama }}</td>
                                <td class="text-center"><span class="badge bg-warning text-dark">{{ $p->jumlah_kunjungan }} kali</span></td>
                                <td class="text-end fw-bold">{{ \App\Helpers\FormatHelper::rupiah($p->total_biaya) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Tidak ada pasien rutin pada tahun ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection