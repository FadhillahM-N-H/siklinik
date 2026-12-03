<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiKlinik - @yield('title', 'Sistem Informasi Klinik')</title>
    <!-- Bootstrap 5 & Bootstrap Icons via CDN (praktis tanpa build step) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; }
        .navbar-klinik { background-color: #991b1b; }
        .sidebar { min-height: calc(100vh - 56px); background-color: #ffffff; border-right: 1px solid #e2e8f0; }
        .sidebar .nav-link { color: #334155; font-weight: 500; padding: 10px 16px; border-radius: 6px; margin-bottom: 4px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <!-- Top Navbar -->
    <nav class="navbar navbar-dark navbar-klinik px-3">
        <a class="navbar-brand fw-bold" href="{{ url('/dashboard') }}">
            <i class="bi bi-hospital me-2"></i>SiKlinik
        </a>
        <div class="d-flex align-items-center text-white small">
            <span class="me-3">Tanggal Acuan: <strong>{{ \App\Helpers\FormatHelper::tanggal(config('klinik.tanggal_acuan')) }}</strong></span>
            <span>Petugas / Kepala Klinik</span>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Navigasi -->
            <aside class="col-md-2 sidebar py-3">
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->is('dashboard*') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a class="nav-link {{ request()->is('pasien*') ? 'active' : '' }}" href="{{ url('/pasien') }}">
                        <i class="bi bi-people me-2"></i>Pasien
                    </a>
                    <a class="nav-link {{ request()->is('dokter*') ? 'active' : '' }}" href="{{ url('/dokter') }}">
                        <i class="bi bi-person-badge me-2"></i>Dokter
                    </a>
                    <a class="nav-link {{ request()->is('kunjungan*') ? 'active' : '' }}" href="{{ url('/kunjungan') }}">
                        <i class="bi bi-clipboard2-pulse me-2"></i>Kunjungan
                    </a>
                    <a class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}" href="{{ url('/laporan') }}">
                        <i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan
                    </a>
                </nav>
            </aside>

            <!-- Area Konten Utama -->
            <main class="col-md-10 py-4 px-4">
                <!-- Notifikasi Sukses / Galat Wajib -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')
</body>
</html>