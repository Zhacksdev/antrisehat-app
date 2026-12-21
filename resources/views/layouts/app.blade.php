<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f766e">
    <title>@yield('title', 'AntriSehat') · {{ config('app.name') }}</title>
    @stack('head')
    <style>
        :root {
            --primary: #0f766e; --primary-dark: #115e59; --primary-soft: #e6f6f4; --ring: #5fd4c7;
            --bg: #f4f7f7; --surface: #fff; --border: #d9e2e2; --line: #edf2f2;
            --text: #13201f; --muted: #566665;
            --danger: #b42318; --danger-soft: #fef3f2;
            --ok: #067647; --ok-soft: #ecfdf3;
            --info: #175cd3; --info-soft: #eff8ff;
            --warn: #b54708;
            --radius: 12px;
            --shadow: 0 1px 2px rgba(16, 24, 40, .05), 0 1px 3px rgba(16, 24, 40, .08);
        }
        * { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; font-size: 16px; line-height: 1.5; color: var(--text); background: var(--bg); }
        a { color: var(--primary); }
        :focus-visible { outline: 3px solid var(--ring); outline-offset: 2px; }
        .wrap { max-width: 1100px; margin: 0 auto; padding: 0 16px; }
        .skip { position: absolute; left: -999px; top: 8px; z-index: 10; background: #fff; padding: .5rem 1rem; border-radius: 8px; }
        .skip:focus { left: 16px; }
        .muted { color: var(--muted); }
        .small { font-size: .875rem; }
        .center { text-align: center; }
        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }

        /* Header & navigasi */
        .topbar { position: sticky; top: 0; z-index: 5; background: var(--primary); color: #fff; box-shadow: 0 1px 0 rgba(0, 0, 0, .08); }
        .topbar-inner { display: flex; align-items: center; gap: 1.5rem; min-height: 60px; }
        .brand { display: flex; align-items: center; gap: .55rem; color: #fff; text-decoration: none; font-weight: 700; font-size: 1.15rem; white-space: nowrap; }
        .brand-logo { display: grid; place-items: center; width: 30px; height: 30px; border-radius: 8px; background: #fff; color: var(--primary); font-weight: 800; font-size: 1.3rem; line-height: 1; }
        .nav { display: flex; gap: .25rem; overflow-x: auto; scrollbar-width: none; }
        .nav::-webkit-scrollbar { display: none; }
        .nav-link { padding: .5rem .75rem; border-radius: 8px; color: #d5f5f0; text-decoration: none; font-weight: 500; white-space: nowrap; }
        .nav-link:hover { background: rgba(255, 255, 255, .12); color: #fff; }
        .nav-link.active { background: #fff; color: var(--primary-dark); }
        .nav-sep { flex: none; width: 1px; margin: .45rem .3rem; background: rgba(255, 255, 255, .3); }
        .lock { margin-left: .2rem; font-size: .8em; }
        @media (max-width: 720px) {
            .topbar-inner { flex-direction: column; align-items: stretch; gap: .25rem; padding-top: .5rem; }
            .nav { margin: 0 -16px; padding: 0 16px .5rem; }
        }

        /* Struktur halaman */
        main.wrap { padding-top: 1.75rem; padding-bottom: 1rem; }
        .page-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; }
        .page-head h1 { margin: 0; font-size: 1.6rem; line-height: 1.2; }
        .lead { margin: .3rem 0 0; color: var(--muted); }
        .card { margin-bottom: 1.25rem; padding: 1.25rem; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); }
        .card-narrow { max-width: 640px; }
        .card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .75rem; }
        .card-title { margin: 0; font-size: 1.15rem; }
        .card-desc { margin: .25rem 0 1rem; color: var(--muted); }
        .grid-2 { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr)); align-items: start; }
        .grid-2 > .card { margin-bottom: 0; }
        .section + .section { margin-top: .5rem; padding-top: 1.25rem; border-top: 1px solid var(--border); }
        .section-title { display: flex; align-items: center; gap: .5rem; margin: 0 0 .85rem; font-size: 1rem; }
        .step { display: grid; place-items: center; width: 26px; height: 26px; border-radius: 50%; background: var(--primary); color: #fff; font-size: .85rem; }
        .footer { padding-bottom: 2rem; color: var(--muted); font-size: .85rem; }

        /* Form */
        .field { min-width: 0; margin: 0 0 1rem; padding: 0; border: 0; }
        .field-row { display: grid; gap: 0 1rem; grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr)); }
        label, legend { display: block; margin-bottom: .35rem; padding: 0; font-size: .925rem; font-weight: 600; }
        .opt { font-weight: 400; color: var(--muted); }
        .req { color: var(--danger); }
        input, select { width: 100%; min-height: 44px; padding: .55rem .75rem; border: 1px solid #b9c6c5; border-radius: 8px; background: #fff; color: inherit; font: inherit; }
        input:focus, select:focus { border-color: var(--primary); outline: 3px solid #b7ebe4; outline-offset: 0; }
        [aria-invalid="true"] { border-color: var(--danger); }
        .hint { margin: .35rem 0 0; font-size: .85rem; color: var(--muted); }
        .hint-warn { color: var(--warn); font-weight: 500; }
        .field-error { margin: .35rem 0 0; font-size: .875rem; font-weight: 500; color: var(--danger); }
        .form-actions { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 1.25rem; }

        /* Tombol */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; min-height: 44px; padding: .55rem 1rem; border: 1px solid transparent; border-radius: 8px; font: inherit; font-weight: 600; line-height: 1.2; text-decoration: none; cursor: pointer; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: #fff; border-color: #b9c6c5; color: var(--text); }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary-dark); }
        .btn-danger { background: #fff; border-color: #f1b5ae; color: var(--danger); }
        .btn-danger:hover { background: var(--danger-soft); }
        .btn-sm { min-height: 36px; padding: .35rem .75rem; font-size: .9rem; }
        .btn-lg { min-height: 52px; font-size: 1.05rem; }
        .btn-block { width: 100%; }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
        .actions form { margin: 0; }

        /* Notifikasi */
        .alert { display: flex; gap: .65rem; margin-bottom: 1.25rem; padding: .85rem 1rem; border: 1px solid; border-radius: 10px; }
        .alert-ok { background: var(--ok-soft); border-color: #abefc6; color: #05603a; }
        .alert-err { background: var(--danger-soft); border-color: #fecdca; color: #912018; }
        .alert-icon { flex: none; font-weight: 700; }
        .alert ul { margin: .25rem 0 0; padding-left: 1.1rem; }

        /* Tabel */
        .table-wrap { overflow-x: auto; margin: 0 -1.25rem; padding: 0 1.25rem; }
        table { width: 100%; min-width: 600px; border-collapse: collapse; }
        th { padding: .6rem .75rem; border-bottom: 1px solid var(--border); color: var(--muted); font-size: .78rem; font-weight: 600; letter-spacing: .04em; text-align: left; text-transform: uppercase; white-space: nowrap; }
        td { padding: .75rem; border-bottom: 1px solid var(--line); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #f8fbfb; }
        .empty { padding: 2rem 1rem; color: var(--muted); text-align: center; }

        /* Badge */
        .badge { display: inline-flex; align-items: center; gap: .25rem; padding: .15rem .6rem; border-radius: 999px; background: #eef2f2; color: #364443; font-size: .8rem; font-weight: 600; white-space: nowrap; }
        .badge-ok { background: var(--ok-soft); color: var(--ok); }
        .badge-info { background: var(--info-soft); color: var(--info); }
        .badge-primary { background: var(--primary-soft); color: var(--primary-dark); }
        .badge-list { display: flex; flex-wrap: wrap; gap: .3rem; }

        /* Kode poli */
        .kode { display: grid; flex: none; place-items: center; width: 40px; height: 40px; border-radius: 10px; background: var(--primary); color: #fff; font-weight: 800; }
    </style>
</head>
<body>
<a class="skip" href="#konten">Lewati ke konten</a>

@php
    $menu = [
        ['antrean.index', 'antrean.index', 'Ambil Antrean', false],
        ['antrean.berjalan', 'antrean.berjalan', 'Layar Antrean', false],
        ['janji-temu.index', 'janji-temu.*', 'Janji Temu', false],
        ['dokters.index', 'dokters.*', 'Dokter', true],
        ['jadwal-dokters.index', 'jadwal-dokters.*', 'Jadwal Praktik', true],
    ];
@endphp

<header class="topbar">
    <div class="wrap topbar-inner">
        <a class="brand" href="{{ route('antrean.index') }}">
            <span class="brand-logo" aria-hidden="true">+</span> AntriSehat
        </a>
        <nav class="nav" aria-label="Menu utama">
            @foreach ($menu as [$route, $pola, $label, $petugas])
                @if ($petugas && ! $menu[$loop->index - 1][3])
                    <span class="nav-sep" aria-hidden="true"></span>
                @endif
                <a href="{{ route($route) }}"
                   class="nav-link {{ request()->routeIs($pola) ? 'active' : '' }}"
                   @if (request()->routeIs($pola)) aria-current="page" @endif>
                    {{ $label }}@if ($petugas)<span class="lock" title="Khusus petugas, perlu login" aria-label="khusus petugas">🔒</span>@endif
                </a>
            @endforeach
        </nav>
    </div>
</header>

<main id="konten" class="wrap">
    @if (session('status') && ! session('tiket'))
        <div class="alert alert-ok" role="status">
            <span class="alert-icon" aria-hidden="true">✓</span>
            <div>{{ session('status') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-err" role="alert">
            <span class="alert-icon" aria-hidden="true">!</span>
            <div>
                <strong>Ada yang perlu diperbaiki:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="wrap footer">AntriSehat · Sistem antrean &amp; janji temu klinik</footer>

@stack('scripts')
</body>
</html>
