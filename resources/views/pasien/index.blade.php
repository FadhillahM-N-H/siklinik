@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Data Pasien</h1>
    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg"></i> Tambah Pasien
    </button>
</div>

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
                <th>JK</th><th>Usia</th><th>Alamat</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarPasien as $p)
                <tr>
                    <td>{{ $p->id_pasien }}</td>
                    <td><a href="{{ route('pasien.show', $p->id_pasien) }}" class="text-decoration-none fw-semibold">{{ $p->nama }}</a></td>
                    <td>{{ \Carbon\Carbon::parse($p->tgl_lahir)->format('d/m/Y') }}</td>
                    <td>{{ $p->jenis_kelamin }}</td>
                    <td>{{ $p->usia }} th</td>
                    <td>{{ $p->alamat }}</td>
                    <td class="text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-ubah"
                                data-id="{{ $p->id_pasien }}"
                                data-nama="{{ $p->nama }}"
                                data-tgl="{{ $p->tgl_lahir }}"
                                data-jk="{{ $p->jenis_kelamin }}"
                                data-alamat="{{ $p->alamat }}">
                            <i class="bi bi-pencil"></i> Ubah
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-hapus"
                                data-id="{{ $p->id_pasien }}"
                                data-nama="{{ $p->nama }}">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Tidak ada data pasien yang cocok.</td></tr>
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

{{-- Modal Tambah Pasien --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('pasien.store') }}" class="modal-content">
            @csrf
            <input type="hidden" name="_form" value="tambah">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Pasien</h5>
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

                <p class="small text-muted">ID pasien dibuat otomatis oleh sistem.</p>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" value="{{ old('_form') === 'tambah' ? old('nama') : '' }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" value="{{ old('_form') === 'tambah' ? old('tgl_lahir') : '' }}"
                           max="{{ config('klinik.tanggal_acuan') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="L" @selected(old('_form') === 'tambah' && old('jenis_kelamin') === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('_form') === 'tambah' && old('jenis_kelamin') === 'P')>Perempuan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control" required>{{ old('_form') === 'tambah' ? old('alamat') : '' }}</textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Ubah Pasien --}}
<div class="modal fade" id="modalUbah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="formUbah" action="{{ old('_form') === 'ubah' ? url('/pasien/' . old('_id')) : '' }}" class="modal-content">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="ubah">
            <input type="hidden" name="_id" id="ubahIdHidden" value="{{ old('_id') }}">

            <div class="modal-header">
                <h5 class="modal-title">Ubah Pasien <span id="ubahIdTeks">{{ old('_id') }}</span></h5>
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
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" id="ubahNama" value="{{ old('_form') === 'ubah' ? old('nama') : '' }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" id="ubahTgl" value="{{ old('_form') === 'ubah' ? old('tgl_lahir') : '' }}"
                           max="{{ config('klinik.tanggal_acuan') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="ubahJk" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="L" @selected(old('_form') === 'ubah' && old('jenis_kelamin') === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('_form') === 'ubah' && old('jenis_kelamin') === 'P')>Perempuan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" id="ubahAlamat" rows="2" class="form-control" required>{{ old('_form') === 'ubah' ? old('alamat') : '' }}</textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Pasien --}}
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="formHapus" action="" class="modal-content">
            @csrf
            @method('DELETE')

            <div class="modal-header">
                <h5 class="modal-title">Hapus Pasien</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <p class="mb-1">Yakin ingin menghapus pasien berikut?</p>
                <p class="fw-bold mb-2"><span id="hapusId"></span> - <span id="hapusNama"></span></p>
                <p class="small text-muted mb-0">Tindakan ini tidak dapat dibatalkan. Pasien yang sudah memiliki riwayat kunjungan tidak dapat dihapus.</p>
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

        // Isi form ubah dari data baris yang diklik
        document.querySelectorAll('.btn-ubah').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                var id = tombol.dataset.id;
                document.getElementById('formUbah').action = '{{ url('/pasien') }}/' + id;
                document.getElementById('ubahIdHidden').value = id;
                document.getElementById('ubahIdTeks').textContent = id;
                document.getElementById('ubahNama').value = tombol.dataset.nama;
                document.getElementById('ubahTgl').value = tombol.dataset.tgl;
                document.getElementById('ubahJk').value = tombol.dataset.jk;
                document.getElementById('ubahAlamat').value = tombol.dataset.alamat;
                modalUbah.show();
            });
        });

        // Isi modal konfirmasi hapus dari data baris yang diklik
        document.querySelectorAll('.btn-hapus').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                var id = tombol.dataset.id;
                document.getElementById('formHapus').action = '{{ url('/pasien') }}/' + id;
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