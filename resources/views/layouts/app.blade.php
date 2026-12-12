<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · TeamTrack</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=JetBrains+Mono:wght@400;500&display=swap">
    <style>
        :root {
            --bg: #0E1116;
            --side: #11151B;
            --panel: #161B22;
            --line: #222A35;
            --text: #E6EDF3;
            --muted: #8B96A5;
            --teal: #2DD4BF;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'Space Grotesk', system-ui, sans-serif;
            line-height: 1.5;
        }

        a {
            color: var(--text);
            text-decoration: none;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 230px;
            flex-shrink: 0;
            background: var(--side);
            border-right: 1px solid var(--line);
            padding: 24px 16px;
        }

        .brand {
            font-weight: 700;
            font-size: 20px;
            padding: 0 12px 24px;
        }

        .brand span {
            color: var(--teal);
        }

        .label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #4B5563;
            padding: 18px 12px 6px;
        }

        .nav a {
            display: block;
            padding: 10px 12px;
            border-radius: 8px;
            color: var(--muted);
            font-size: 15px;
        }

        .nav a:hover {
            color: var(--text);
        }

        .nav a.on {
            background: #1B2430;
            color: var(--teal);
        }

        .nav .mati {
            display: block;
            padding: 10px 12px;
            color: #3B4553;
            font-size: 15px;
        }

        .nav .mati small {
            font-size: 11px;
            color: #3B4553;
            margin-left: 6px;
        }

        .content {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 16px 36px;
            background: var(--bg);
            border-bottom: 1px solid var(--line);
        }

        .mono {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--teal);
        }

        .main {
            padding: 32px 36px;
            box-sizing: border-box;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 22px;
        }

        .status,
        .okbox {
            background: #0F2A22;
            border: 1px solid #065F46;
            color: #6EE7B7;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .errbox {
            background: #2A1517;
            border: 1px solid #7F1D1D;
            color: #FCA5A5;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .btn,
        .btn-s,
        .btn-d {
            display: inline-block;
            border-radius: 9px;
            padding: 9px 14px;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .btn {
            background: var(--teal);
            color: #0E1116;
            border: 1px solid var(--teal);
        }

        .btn-s {
            background: transparent;
            color: var(--text);
            border: 1px solid #2A3441;
        }

        .btn-s:hover {
            border-color: var(--teal);
            color: var(--teal);
        }

        .btn-d {
            background: transparent;
            color: #FCA5A5;
            border: 1px solid #7F1D1D;
        }

        .pill {
            display: inline-block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            padding: 3px 8px;
            border-radius: 6px;
            background: #1B2430;
            color: #818CF8;
        }

        .muted {
            color: var(--muted);
        }

        .lbl {
            font-size: 13px;
            color: var(--muted);
            display: block;
            margin-top: 12px;
        }

        .inp,
        .sel,
        .txt {
            box-sizing: border-box;
            width: 100%;
            background: #0E1116;
            border: 1px solid #2A3441;
            border-radius: 9px;
            padding: 10px 12px;
            color: var(--text);
            font: inherit;
            font-size: 14px;
        }

        .tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .tbl th {
            text-align: left;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 500;
            padding: 11px 12px;
            border-bottom: 1px solid var(--line);
        }

        .tbl td {
            padding: 12px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
        }

        @media (max-width:900px) {
            .sidebar {
                display: none;
            }

            .main {
                padding: 20px;
            }

            .topbar {
                padding: 14px 20px;
            }
        }
    </style>
</head>

<body>
    @php
    $user = auth()->user();
    $kelompokNav = $user?->kelompokUtama();
    $kelompokNav?->loadMissing('proyek.mataKuliah');
    $rute = (string) request()->route()?->getName();
    $belumBaca = $user ? \App\Models\Notifikasi::where('user_id', $user->id)->whereNull('dibaca_at')->count() : 0;

    // Menu kelompok hanya tampil sesuai peran dan keanggotaan, bukan hanya karena punya kelompok.
    $anggotaKelompok = ($user->isMahasiswa() && $kelompokNav && $kelompokNav->adalahAnggota($user)) ? $kelompokNav : null;
    $pengampuKelompok = ($user->isDosen() && $kelompokNav && (int) $kelompokNav->proyek?->mataKuliah?->dosen_id === (int) $user->id) ? $kelompokNav : null;

    // [label, nama route, parameter, awalan rute yang membuat menu aktif, boleh tampil?]
    $menuKelompok = [
    ['Tugas', 'kelompok.tugas', [$anggotaKelompok], ['kelompok.tugas', 'tugas.'], (bool) $anggotaKelompok],
    ['Kontribusi', 'kelompok.tugas', [$anggotaKelompok], ['kontribusi.'], (bool) $anggotaKelompok],
    ['Verifikasi', 'verifikasi.index', [$anggotaKelompok ?? $pengampuKelompok], ['verifikasi.'], (bool) ($anggotaKelompok ?? $pengampuKelompok)],
    ['Peer Review', 'peer_review.form', [$anggotaKelompok], ['peer_review.form', 'peer_review.store'], (bool) $anggotaKelompok],
    ['Periode Review', 'peer_review.periode', [$pengampuKelompok], ['peer_review.periode', 'peer_review.buka', 'peer_review.tutup'], (bool) $pengampuKelompok],
    ['Penilaian', 'nilai.form', [$pengampuKelompok], ['nilai.'], (bool) $pengampuKelompok],
    ['Laporan', 'laporan.index', [$anggotaKelompok ?? $pengampuKelompok], ['laporan.'], (bool) ($anggotaKelompok ?? $pengampuKelompok)],
    ];

    $menuLain = [
    ['Gabung Kelompok', 'gabung.index', [], ['gabung.'], $user->isMahasiswa()],
    ['Proyek', 'proyek.index', [], ['proyek.'], $user->isDosen() || $user->isAdmin()],
    ];

    $menuAdmin = [
    ['Kelola Pengguna', 'pengguna.index', [], ['pengguna.'], $user->isAdmin()],
    ['Data Master', 'master.mata_kuliah.index', [], ['master.'], $user->isAdmin()],
    ];
    @endphp

    <div class="layout">
        <aside class="sidebar">
            <div class="brand">Team<span>Track</span></div>

            <nav class="nav">
                <a class="{{ in_array($rute, ['dashboard', 'kelompok.dashboard']) ? 'on' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>

                @foreach ($menuKelompok as [$label, $route, $params, $pola, $tampil])
                @php $aktif = collect($pola)->contains(fn ($p) => str_starts_with($rute, $p)); @endphp
                @if ($tampil && Route::has($route))
                <a class="{{ $aktif ? 'on' : '' }}" href="{{ route($route, $params) }}">{{ $label }}</a>
                @endif
                @endforeach

                @foreach ($menuLain as [$label, $route, $params, $pola, $tampil])
                @if ($tampil && Route::has($route))
                @php $aktif = collect($pola)->contains(fn ($p) => str_starts_with($rute, $p)); @endphp
                <a class="{{ $aktif ? 'on' : '' }}" href="{{ route($route, $params) }}">{{ $label }}</a>
                @endif
                @endforeach

                @if ($user->isAdmin())
                <div class="label">Admin</div>
                @foreach ($menuAdmin as [$label, $route, $params, $pola, $tampil])
                @php $aktif = collect($pola)->contains(fn ($p) => str_starts_with($rute, $p)); @endphp
                @if (Route::has($route))
                <a class="{{ $aktif ? 'on' : '' }}" href="{{ route($route, $params) }}">{{ $label }}</a>
                @else
                <span class="mati">{{ $label }}<small>segera</small></span>
                @endif
                @endforeach
                @endif
            </nav>
        </aside>

        <div class="content">
            <header class="topbar">
                <div class="mono">{{ $kelompokNav?->nama ?? 'TeamTrack' }}</div>
                <div style="display:flex;align-items:center;gap:16px">
                    @if (Route::has('notifikasi.index'))
                    <a class="btn-s" href="{{ route('notifikasi.index') }}" style="text-decoration:none">
                        Notifikasi
                        @if ($belumBaca > 0)<span class="pill">{{ $belumBaca }}</span>@endif
                    </a>
                    @endif
                    <span style="font-size:14px;color:#8B96A5">{{ $user->name }} · <span class="mono">{{ $user->role }}</span></span>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0">
                        @csrf
                        <button class="btn-s" type="submit">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="main">
                @if (session('status'))
                <div class="status">{{ session('status') }}</div>
                @endif
                @if ($errors->has('umum'))
                <div class="errbox">{{ $errors->first('umum') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>