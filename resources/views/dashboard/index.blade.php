@extends('layouts.app')

@section('title', 'Dashboard Klinik')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Klinik</h3>
        <small class="text-muted">Ringkasan operasional dan analitik data klinik</small>
    </div>

    <form method="GET" action="{{ route('dashboard') }}" class="d-flex gap-2">
        <input type="month" name="periode" value="{{ $periode }}" class="form-control">
        <button type="submit" class="btn btn-danger">Tampilkan</button>
    </form>
</div>

<!-- 4 Kartu Ringkasan Atas -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-danger">
            <div class="card-body">
                <div class="text-muted small">Pasien Terdaftar</div>
                <h2 class="fw-bold text-danger mb-0">{{ $ringkasan['total_pasien'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-secondary">
            <div class="card-body">
                <div class="text-muted small">Total Dokter</div>
                <h2 class="fw-bold text-dark mb-0">{{ $ringkasan['total_dokter'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-primary">
            <div class="card-body">
                <div class="text-muted small">Kunjungan ({{ \App\Helpers\FormatHelper::tanggal($periode . '-01', 'M Y') }})</div>
                <h2 class="fw-bold text-primary mb-0">{{ $ringkasan['kunjungan_bulan'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-success">
            <div class="card-body">
                <div class="text-muted small">Pendapatan ({{ \App\Helpers\FormatHelper::tanggal($periode . '-01', 'M Y') }})</div>
                <h4 class="fw-bold text-success mb-0 mt-1">{{ \App\Helpers\FormatHelper::rupiah($ringkasan['pendapatan_bulan']) }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Baris 1: Soal 4c & Soal 4f -->
<div class="row g-3 mb-4" id="baris-analitik-1">
    <!-- Soal 4c: Kinerja Dokter per Bulan -->
    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>Kinerja Dokter – {{ \App\Helpers\FormatHelper::tanggal($periode . '-01', 'F Y') }}</span>
                <span class="badge bg-danger">Soal 4c</span>
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Dokter</th>
                            <th>Spesialis</th>
                            <th class="text-center">Kunjungan</th>
                            <th class="text-end">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kinerjaDokter as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row->nama_dokter }}</td>
                                <td>{{ $row->spesialis }}</td>
                                <td class="text-center">{{ $row->jumlah_kunjungan }}</td>
                                <td class="text-end fw-semibold">{{ \App\Helpers\FormatHelper::rupiah($row->total_pendapatan) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Tidak ada kunjungan pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Soal 4f: Komposisi Pasien L/P -->
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>Komposisi Pasien (L / P)</span>
                <span class="badge bg-danger">Soal 4f</span>
            </div>
            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                <div style="max-width: 240px; width: 100%;">
                    <canvas id="chartKomposisi"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Baris 2: Soal 4g & Soal 4i -->
<div class="row g-3">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>5 Diagnosa Terbanyak</span>
                <span class="badge bg-danger">Soal 4g</span>
            </div>
            <div class="card-body">
                <canvas id="chartDiagnosa" height="140"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between">
                <span>Dokter Belum Menangani Pasien</span>
                <span class="badge bg-danger">Soal 4i</span>
            </div>
            <div class="card-body">
                @forelse($dokterBelumAktif as $dok)
                    <div class="p-3 mb-2 bg-light rounded border-start border-4 border-warning">
                        <div class="fw-bold">{{ $dok->nama_dokter }}</div>
                        <div class="small text-muted mb-1">Spesialis: {{ $dok->spesialis }}</div>
                        <span class="badge bg-warning text-dark">0 kunjungan</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">Semua dokter sudah pernah menangani pasien.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Grafik Komposisi Pasien (Soal 4f)
    const dataKomposisi = @json($komposisiPasien);
    new Chart(document.getElementById('chartKomposisi'), {
        type: 'doughnut',
        data: {
            labels: dataKomposisi.map(item => item.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'),
            datasets: [{
                data: dataKomposisi.map(item => item.jumlah_pasien),
                backgroundColor: ['#0284c7', '#e11d48']
            }]
        }
    });

    // Grafik 5 Diagnosa Terbanyak (Soal 4g)
    const dataDiagnosa = @json($diagnosaTerbanyak);
    new Chart(document.getElementById('chartDiagnosa'), {
        type: 'bar',
        data: {
            labels: dataDiagnosa.map(item => item.diagnosa),
            datasets: [{
                label: 'Jumlah Kasus',
                data: dataDiagnosa.map(item => item.jumlah_kasus),
                backgroundColor: '#be123c',
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>
@endpush