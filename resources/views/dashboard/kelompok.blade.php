@extends('layouts.app')

@section('title', 'Dashboard Progres')

@section('content')
    <style>
        .muted{color:#8B96A5;margin:0}
        .stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
        .two{display:grid;grid-template-columns:1.2fr 1fr;gap:16px;margin-top:16px}
        .card-k{font-size:30px;font-weight:700;margin-top:6px}
        .bar{height:8px;background:#222A35;border-radius:99px;overflow:hidden;margin:8px 0 14px}
        .bar i{display:block;height:100%;background:linear-gradient(90deg,#2DD4BF,#818CF8)}
        .row{display:flex;justify-content:space-between;align-items:center;gap:12px;font-size:14px;padding:8px 0}
        .pill{display:inline-block;font-family:'JetBrains Mono',monospace;font-size:11px;padding:3px 8px;border-radius:6px;background:#1B2430;color:#818CF8;white-space:nowrap}
        .ok{color:#34D399}
        .warn{color:#FBBF24}
        .bad{color:#FCA5A5}
        @media (max-width:900px){.stats{grid-template-columns:1fr 1fr}.two{grid-template-columns:1fr}}
    </style>

    <div class="mono">{{ $kelompok->proyek->mataKuliah->nama }} · {{ $kelompok->proyek->nama }}</div>
    <h1 style="font-size:32px;margin:8px 0 26px">Dashboard Progres · {{ $kelompok->nama }}</h1>

    <div class="stats">
        <div class="card">
            <div class="mono">Tugas aktif</div>
            <div class="card-k">{{ $tugasAktif }}</div>
        </div>
        <div class="card">
            <div class="mono">Menunggu review</div>
            <div class="card-k warn">{{ $menungguReview }}</div>
        </div>
        <div class="card">
            <div class="mono">Selesai</div>
            <div class="card-k ok">{{ $selesai }}</div>
        </div>
        <div class="card">
            <div class="mono">Jam terverifikasi</div>
            <div class="card-k">{{ $totalJam }}</div>
        </div>
    </div>

    <div class="two">
        <div class="card">
            <div class="mono">Kontribusi per anggota</div>
            @forelse ($anggota as $a)
                <div class="row" style="margin-top:12px;padding-bottom:0">
                    <span>
                        {{ $a['nama'] }}
                        @if ($a['peran'] === 'ketua')
                            <span class="pill">ketua</span>
                        @endif
                    </span>
                    <span>{{ $a['persen'] }}%</span>
                </div>
                <div class="bar"><i style="width: {{ $a['persen'] }}%"></i></div>
            @empty
                <p class="muted">Belum ada anggota.</p>
            @endforelse
            <p style="font-size:12px;color:#8B96A5;margin:10px 0 0">
                Hanya kontribusi terverifikasi yang dihitung. Dihitung di server.
            </p>
        </div>

        <div class="card">
            <div class="mono">Kontribusi terbaru</div>
            @forelse ($recent as $r)
                <div class="row">
                    <span>{{ $r['judul'] }} · {{ $r['nama'] }}</span>
                    <span class="pill">{{ $r['status_label'] }}</span>
                </div>
            @empty
                <p class="muted" style="margin-top:12px">Belum ada kontribusi.</p>
            @endforelse
        </div>
    </div>

    <div class="card" style="margin-top:16px">
        <div class="mono">Tenggat terdekat</div>
        @forelse ($tenggat as $t)
            <div class="row">
                <span>{{ $t['judul'] }} · {{ $t['status'] }}</span>
                <span class="{{ $t['terlambat'] ? 'bad' : 'warn' }}">
                    {{ $t['tenggat'] }}{{ $t['terlambat'] ? ' · Terlambat' : '' }}
                </span>
            </div>
        @empty
            <p class="muted" style="margin-top:12px">Tidak ada tugas dengan tenggat aktif.</p>
        @endforelse
    </div>
@endsection
