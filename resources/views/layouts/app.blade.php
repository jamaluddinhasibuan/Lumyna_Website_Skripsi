<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Lumyna Distribusi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    @stack('head')
</head>
<body>
@php
    $user = auth()->user();
    $admin = $user->isAdmin();
    // Sub-menu Modul 1 (Registrasi Mitra & Distribusi) — modul penelitian ini,
    // berbeda untuk admin pengelola dan pengurus masjid/musala.
    $subModul1 = $admin ? [
        ['dashboard', 'Dashboard', 'grid', 'dashboard'],
        ['jenis-barang.index', 'Jenis Barang', 'tag', 'jenis-barang.*'],
        ['mitra.index', 'Data Mitra', 'users', 'mitra.*'],
        ['barang-masuk.index', 'Barang Masuk', 'inbox', 'barang-masuk.*'],
        ['distribusi.index', 'Distribusi', 'truck', 'distribusi.*'],
        ['riwayat.index', 'Riwayat Pelacakan', 'history', 'riwayat.*'],
        ['uji-qr.index', 'Uji Keterbacaan QR', 'flask', 'uji-qr.*'],
        ['scan', 'Pindai QR Code', 'scan', 'scan'],
    ] : [
        ['pengurus.index', 'Distribusi Masuk', 'package-check', 'pengurus.*'],
        ['scan', 'Pindai QR Code', 'scan', 'scan'],
    ];
    $modul1Aktif = collect($subModul1)->contains(fn ($s) => request()->routeIs($s[3]));
@endphp

<header class="topbar">
    <button class="menu-toggle" type="button" onclick="document.querySelector('.sidebar').classList.toggle('open')" aria-label="Menu">
        <x-icon name="menu" size="lg" />
    </button>
    <a href="{{ route('home') }}" class="brand">
        <x-logo :height="38" />
        <div class="brand-sub">Pencatatan &amp;<br>Distribusi Perlengkapan</div>
    </a>
    <div class="spacer"></div>
    <div class="user-menu">
        <button class="user-btn" type="button" onclick="this.nextElementSibling.classList.toggle('open')">
            <span class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            <span>
                <div class="user-name">{{ $user->name }}</div>
                <div class="user-role">{{ $admin ? 'Admin pengelola' : 'Pengurus '.($user->mitra->nama ?? 'masjid') }}</div>
            </span>
            <x-icon name="chevron-down" size="sm" class="muted" />
        </button>
        <div class="dropdown">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"><x-icon name="logout" size="sm" /> Keluar</button>
            </form>
        </div>
    </div>
</header>

<aside class="sidebar">
    <nav>
            <div class="nav-label">Modul Sistem</div>
            @foreach (config('modul') as $no => $m)
                @if ($m['aktif'])
                    <details class="modul-group" {{ $modul1Aktif ? 'open' : '' }}>
                        <summary class="nav-item modul-item {{ $modul1Aktif ? 'active' : '' }}" title="{{ $m['nama'] }}">
                            <span class="ic modul-no">{{ $no }}</span>
                            <span class="modul-text">{{ $m['singkat'] }}</span>
                            <x-icon name="chevron-down" size="sm" class="modul-caret" />
                        </summary>
                        <div class="submenu">
                            @foreach ($subModul1 as [$route, $text, $icon, $pattern])
                                <a href="{{ route($route) }}" class="sub-item {{ request()->routeIs($pattern) ? 'active' : '' }}">
                                    <x-icon :name="$icon" size="sm" />{{ $text }}
                                </a>
                            @endforeach
                        </div>
                    </details>
                @else
                    @php $on = request()->routeIs('modul.show') && (int) request()->route('nomor') === $no; @endphp
                    <a href="{{ route('modul.show', $no) }}" class="nav-item modul-item {{ $on ? 'active' : '' }}" title="{{ $m['nama'] }}">
                        <span class="ic modul-no">{{ $no }}</span>
                        <span class="modul-text">{{ $m['singkat'] }}</span>
                    </a>
                @endif
            @endforeach
    </nav>
    <div class="side-card">
        <b>Lumyna v1.0</b>
        <span>{{ now()->translatedFormat('l, j M Y') }}</span>
    </div>
</aside>

<main class="main">
    <div class="content">
        @if (session('success'))
            <div class="alert alert-success"><x-icon name="check-circle" /> <div>{{ session('success') }}</div></div>
        @endif
        @if (session('error'))
            <div class="alert alert-error"><x-icon name="alert" /> <div>{{ session('error') }}</div></div>
        @endif

        @yield('content')
    </div>
    <footer class="footer">
        <span style="display:flex;align-items:center;gap:8px"><x-logo :height="22" /> &copy; {{ date('Y') }} Lumyna by Rekyndness</span>
        <span class="mono">v1.0.0 · Laravel {{ app()->version() }}</span>
    </footer>
</main>

<script>
    document.addEventListener('click', (e) => {
        document.querySelectorAll('.dropdown.open').forEach(d => {
            if (!d.parentElement.contains(e.target)) d.classList.remove('open');
        });
        const sb = document.querySelector('.sidebar');
        if (sb.classList.contains('open') && !sb.contains(e.target) && !e.target.closest('.menu-toggle')) sb.classList.remove('open');
    });
    document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {
        if (!confirm(f.dataset.confirm)) e.preventDefault();
    }));
    function openModal(id) { document.getElementById(id).classList.add('open'); }
    function closeModal(id) { document.getElementById(id).classList.remove('open'); }
    document.querySelectorAll('.modal-bg').forEach(m => m.addEventListener('click', e => { if (e.target === m) m.classList.remove('open'); }));
</script>
@stack('scripts')
</body>
</html>
