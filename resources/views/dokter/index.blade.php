@extends('layouts.app')

@section('title', 'Data Dokter')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Data Dokter</h1>
    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg"></i> Tambah Dokter
    </button>
</div>

{{-- Pencarian + filter spesialis (Soal 4a) --}}
<form method="GET" action="{{ route('dokter.index') }}" class="row g-2 mb-3">
    @if($aktif)
        <input type="hidden" name="aktif" value="1">
    @endif
    <div class="col-sm-6 col-md-4">
        <input type="text" name="cari" value="{{ $cari }}"
               class="form-control form-control-sm" placeholder="Cari nama atau ID dokter...">
    </div>
    <div class="col-sm-6 col-md-3">
        <select name="spesialis" class="form-select form-select-sm">
            <option value="">Semua spesialis</option>
            @foreach($daftarSpesialis as $s)
                <option value="{{ $s->spesialis }}" @selected($spesialis === $s->spesialis)>{{ $s->spesialis }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Terapkan</button>
        @if($cari !== '' || $spesialis !== '')
            <a href="{{ route('dokter.index', ['aktif' => $aktif ? 1 : null]) }}"
               class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

{{-- Filter dokter aktif (Soal 4e) --}}
<div class="mb-3">
    <a href="{{ route('dokter.index', ['cari' => $cari ?: null, 'spesialis' => $spesialis ?: null]) }}"
       class="btn btn-sm {{ $aktif ? 'btn-outline-secondary' : 'btn-secondary' }}">Semua</a>
    <a href="{{ route('dokter.index', ['aktif' => 1, 'cari' => $cari ?: null, 'spesialis' => $spesialis ?: null]) }}"
       class="btn btn-sm {{ $aktif ? 'btn-secondary' : 'btn-outline-secondary' }}">Dokter Aktif (&gt; 2 pasien berbeda)</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th><th>Nama Dokter</th><th>Spesialis</th>
                <th class="text-end">Pasien Berbeda</th><th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarDokter as $d)
                <tr>
                    <td>{{ $d->id_dokter }}</td>
                    <td class="fw-semibold">{{ $d->nama_dokter }}</td>
                    <td>{{ $d->spesialis }}</td>
                    <td class="text-end">{{ $d->jumlah_pasien }}</td>
                    <td>
                        @if((int) $d->jumlah_kunjungan === 0)
                            {{-- Soal 4i --}}
                            <span class="badge bg-secondary">Belum Pernah Menangani</span>
                        @elseif((int) $d->jumlah_pasien > 2)
                            {{-- Soal 4e --}}
                            <span class="badge bg-success">Aktif</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-ubah"
                                data-id="{{ $d->id_dokter }}"
                                data-nama="{{ $d->nama_dokter }}"
                                data-spesialis="{{ $d->spesialis }}">
                            <i class="bi bi-pencil"></i> Ubah
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-hapus"
                                data-id="{{ $d->id_dokter }}"
                                data-nama="{{ $d->nama_dokter }}">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Tidak ada data dokter yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center">
    <small class="text-muted">
        Menampilkan {{ $daftarDokter->firstItem() ?? 0 }}–{{ $daftarDokter->lastItem() ?? 0 }}
        dari {{ $daftarDokter->total() }} dokter
    </small>
    {{ $daftarDokter->links('pagination::bootstrap-5') }}
</div>

<datalist id="daftarSpesialisList">
    @foreach($daftarSpesialis as $s)
        <option value="{{ $s->spesialis }}">
    @endforeach
</datalist>

{{-- Modal Tambah Dokter --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('dokter.store') }}" class="modal-content">
            @csrf
            <input type="hidden" name="_form" value="tambah">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Dokter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                @if(old('_form') === 'tambah' && $errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $pesan)
                                <li>{{ $pesan }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <p class="small text-muted">ID dokter dibuat otomatis oleh sistem (D001, D002, ...).</p>

                <div class="mb-3">
                    <label class="form-label">Nama Dokter</label>
                    <input type="text" name="nama_dokter" value="{{ old('_form') === 'tambah' ? old('nama_dokter') : '' }}"
                           maxlength="100" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Spesialis</label>
                    <input type="text" name="spesialis" value="{{ old('_form') === 'tambah' ? old('spesialis') : '' }}"
                           maxlength="50" list="daftarSpesialisList" class="form-control" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Ubah Dokter --}}
<div class="modal fade" id="modalUbah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="formUbah" action="{{ old('_form') === 'ubah' ? url('/dokter/' . old('_id')) : '' }}" class="modal-content">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="ubah">
            <input type="hidden" name="_id" id="ubahIdHidden" value="{{ old('_id') }}">

            <div class="modal-header">
                <h5 class="modal-title">Ubah Dokter <span id="ubahIdTeks">{{ old('_id') }}</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                @if(old('_form') === 'ubah' && $errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $pesan)
                                <li>{{ $pesan }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Nama Dokter</label>
                    <input type="text" name="nama_dokter" id="ubahNama" value="{{ old('_form') === 'ubah' ? old('nama_dokter') : '' }}"
                           maxlength="100" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Spesialis</label>
                    <input type="text" name="spesialis" id="ubahSpesialis" value="{{ old('_form') === 'ubah' ? old('spesialis') : '' }}"
                           maxlength="50" list="daftarSpesialisList" class="form-control" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Dokter --}}
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="formHapus" action="" class="modal-content">
            @csrf
            @method('DELETE')

            <div class="modal-header">
                <h5 class="modal-title">Hapus Dokter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <p class="mb-1">Yakin ingin menghapus dokter berikut?</p>
                <p class="fw-bold mb-2"><span id="hapusId"></span> - <span id="hapusNama"></span></p>
                <p class="small text-muted mb-0">Dokter yang sudah memiliki riwayat kunjungan pasien tidak dapat dihapus.</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalUbah = new bootstrap.Modal(document.getElementById('modalUbah'));
        var modalHapus = new bootstrap.Modal(document.getElementById('modalHapus'));

        document.querySelectorAll('.btn-ubah').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                var id = tombol.dataset.id;
                document.getElementById('formUbah').action = '{{ url('/dokter') }}/' + id;
                document.getElementById('ubahIdHidden').value = id;
                document.getElementById('ubahIdTeks').textContent = id;
                document.getElementById('ubahNama').value = tombol.dataset.nama;
                document.getElementById('ubahSpesialis').value = tombol.dataset.spesialis;
                modalUbah.show();
            });
        });

        document.querySelectorAll('.btn-hapus').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                var id = tombol.dataset.id;
                document.getElementById('formHapus').action = '{{ url('/dokter') }}/' + id;
                document.getElementById('hapusId').textContent = id;
                document.getElementById('hapusNama').textContent = tombol.dataset.nama;
                modalHapus.show();
            });
        });

        // Buka kembali modal jika validasi gagal
        @if(old('_form') === 'tambah')
            new bootstrap.Modal(document.getElementById('modalTambah')).show();
        @elseif(old('_form') === 'ubah')
            modalUbah.show();
        @endif
    });
</script>
@endsection
