@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<style>
    .tbl {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px
    }

    .tbl th {
        text-align: left;
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: #8B96A5;
        font-weight: 500;
        padding: 11px 12px;
        border-bottom: 1px solid #222A35
    }

    .tbl td {
        padding: 12px;
        border-bottom: 1px solid #222A35;
        vertical-align: top
    }

    .btn {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 9px;
        font-weight: 700;
        font-size: 14px;
        background: #2DD4BF;
        color: #0E1116;
        text-decoration: none
    }

    .btn-s {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 9px;
        font-weight: 700;
        font-size: 14px;
        background: transparent;
        color: #E6EDF3;
        border: 1px solid #2A3441;
        text-decoration: none
    }

    .muted {
        color: #8B96A5
    }
</style>

<div style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap">
    <div>
        <div class="mono">{{ $kelompok->nama }} · laporan</div>
        <h1 style="font-size:32px;margin:8px 0 0">Laporan Kelompok</h1>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn-s" href="{{ route('laporan.csv', $kelompok) }}">Unduh CSV</a>
        <a class="btn" href="{{ route('laporan.pdf', $kelompok) }}">Unduh PDF</a>
    </div>
</div>

<div class="card" style="margin-top:22px;padding:0;overflow:auto">
    <table class="tbl">
        <thead>
            <tr>
                <th>Nama</th>
                <th>NPM</th>
                <th>Peran</th>
                <th>Jam terverifikasi</th>
                <th>Kontribusi</th>
                <th>Rata-rata peer</th>
                <th>Nilai akhir</th>
                <th>Nilai dosen</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekap as $r)
            <tr>
                <td>
                    {{ $r['nama'] }}
                    @if ($r['umpan_balik'])
                    <div class="muted" style="font-size:12px;margin-top:4px">Umpan balik: {{ $r['umpan_balik'] }}</div>
                    @endif
                </td>
                <td>{{ $r['npm'] ?? '—' }}</td>
                <td>{{ $r['peran'] }}</td>
                <td>{{ $r['jam'] }}</td>
                <td>{{ $r['persen'] }}%</td>
                <td>{{ $r['rata_peer'] !== null ? $r['rata_peer'] : '—' }}</td>
                <td>{{ $r['nilai_akhir'] !== null ? $r['nilai_akhir'] : '—' }}</td>
                <td>{{ $r['nilai_dosen'] !== null ? $r['nilai_dosen'] : '—' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="muted">Belum ada anggota.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection