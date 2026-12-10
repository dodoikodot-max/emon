<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'E-Monitoring Audit') · Bank Bengkulu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f3f6fa; color: #1c2b43; }
        .navbar, .sidebar { background: #12345a; }
        .brand { font-weight: 700; letter-spacing: .02em; }
        .sidebar { min-height: calc(100vh - 56px); }
        .sidebar a { display: block; color: #dce7f3; text-decoration: none; padding: .6rem .8rem; border-radius: .4rem; }
        .sidebar a:hover { background: #244a72; }
        .card { border: 0; box-shadow: 0 2px 12px #163c6410; }
        .stat { font-size: 1.75rem; font-weight: 700; color: #12345a; }
        .table thead { background: #edf3f9; }
        .badge-status { background: #e8eff7; color: #12345a; }
        .main-wrap { min-height: calc(100vh - 56px); }
        footer { color: #718096; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand brand" href="{{ auth()->check() ? route('dashboard') : route('login') }}">BANK BENGKULU · E-MONITORING AUDIT</a>
            @auth
                <div class="d-flex align-items-center gap-3 text-white">
                    <a href="{{ route('notifications.index') }}" class="text-white">Notifikasi</a>
                    <span>{{ auth()->user()->name }}</span>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-light">Keluar</button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row main-wrap">
            @auth
                <aside class="col-lg-2 p-3 sidebar">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    @if(in_array(auth()->user()->role->name, ['administrator', 'auditor']))
                        <a href="{{ route('assignments.index') }}">Data Pemeriksaan</a>
                        <a href="{{ route('findings.index') }}">Data Temuan</a>
                        <a href="{{ route('monitoring.index') }}">Monitoring Tindak Lanjut</a>
                        <a href="{{ route('verifications.index') }}">Verifikasi</a>
                    @endif
                    @if(auth()->user()->role->name === 'auditee')
                        <a href="{{ route('unit-findings.index') }}">Temuan Unit Kerja</a>
                    @endif
                    <a href="{{ route('reports.index') }}">Laporan</a>
                    <a href="{{ route('notifications.index') }}">Notifikasi</a>
                </aside>
                <main class="col-lg-10 p-4">
            @endauth
            @guest
                <main class="col-12 p-4">
            @endguest
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @yield('content')
                </main>
        </div>
    </div>

    <footer class="text-center py-3 small">E-Monitoring Temuan Audit Internal · Bank Bengkulu</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
