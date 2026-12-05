@extends('layouts.app')

@section('title', 'Registrasi Kunjungan')

@section('content')
@php $mode = old('mode_pasien', 'lama'); @endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Registrasi Kunjungan</h1>
    <a href="{{ route('kunjungan.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<form method="POST" action="{{ route('kunjungan.store') }}" class="card">
    @csrf
    <div class="card-body">

        <div class="mb-3">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="mode_pasien" id="modeLama" value="lama" @checked($mode === 'lama')>
                <label class="form-check-label" for="modeLama">Pasien lama</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="mode_pasien" id="modeBaru" value="baru" @checked($mode === 'baru')>
                <label class="form-check-label" for="modeBaru">Pasien baru</label>
            </div>
        </div>

        {{-- Pasien lama --}}
        <div id="blokLama" class="mb-3">
            <label class="form-label">Pasien</label>
            <input type="text" id="cariPasien" class="form-control form-control-sm mb-2"
                   placeholder="Ketik untuk mencari nama atau ID pasien...">
            <select name="id_pasien" id="selectPasien" class="form-select">
                <option value="">-- Pilih pasien --</option>
                @foreach($daftarPasien as $p)
                    <option value="{{ $p->id_pasien }}" @selected(old('id_pasien', $idPasien) === $p->id_pasien)>
                        {{ $p->id_pasien }} - {{ $p->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Pasien baru --}}
        <div id="blokBaru" class="border rounded p-3 mb-3" style="display:none;">
            <p class="small text-muted mb-2">Biodata pasien baru. ID pasien dibuat otomatis. Pasien dan kunjungan disimpan dalam satu transaksi.</p>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" maxlength="100" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" value="{{ old('tgl_lahir') }}"
                           max="{{ config('klinik.tanggal_acuan') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="">-- Pilih --</option>
                        <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}" maxlength="200" class="form-control">
                </div>
            </div>
        </div>

        <hr>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Dokter</label>
                <select name="id_dokter" class="form-select" required>
                    <option value="">-- Pilih dokter --</option>
                    @foreach($daftarDokter as $d)
                        <option value="{{ $d->id_dokter }}" @selected(old('id_dokter') === $d->id_dokter)>
                            {{ $d->nama_dokter }} ({{ $d->spesialis }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Kunjungan</label>
                <input type="date" name="tgl_kunjungan" value="{{ old('tgl_kunjungan', config('klinik.tanggal_acuan')) }}"
                       max="{{ config('klinik.tanggal_acuan') }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Biaya (Rp)</label>
                <input type="number" name="biaya" value="{{ old('biaya') }}" min="1" step="1" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label">Diagnosa</label>
                <input type="text" name="diagnosa" value="{{ old('diagnosa') }}" maxlength="150" class="form-control" required>
            </div>
        </div>
    </div>
    <div class="card-footer text-end">
        <a href="{{ route('kunjungan.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Kunjungan</button>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var blokLama = document.getElementById('blokLama');
        var blokBaru = document.getElementById('blokBaru');

        function atur() {
            var baru = document.getElementById('modeBaru').checked;
            blokBaru.style.display = baru ? '' : 'none';
            blokLama.style.display = baru ? 'none' : '';
        }
        document.getElementById('modeLama').addEventListener('change', atur);
        document.getElementById('modeBaru').addEventListener('change', atur);
        atur();

        // Cari pasien lama: saring pilihan dropdown
        document.getElementById('cariPasien').addEventListener('input', function () {
            var kata = this.value.toLowerCase();
            Array.prototype.forEach.call(document.getElementById('selectPasien').options, function (opsi, i) {
                opsi.hidden = i > 0 && opsi.text.toLowerCase().indexOf(kata) === -1;
            });
        });
    });
</script>
@endsection
