@extends('layouts.app')

@section('title', 'Tugas')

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
        padding: 13px 12px;
        border-bottom: 1px solid #222A35;
        vertical-align: top
    }

    .pill {
        display: inline-block;
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 6px;
        background: #1B2430;
        color: #818CF8;
        white-space: nowrap
    }

    .btn {
        display: inline-block;
        padding: 9px 14px;
        border-radius: 9px;
        font-weight: 700;
        font-size: 13px;
        background: #2DD4BF;
        color: #0E1116;
        border: 0;
        font-family: inherit;
        cursor: pointer;
        text-decoration: none
    }

    .btn-s {
        background: transparent;
        color: #E6EDF3;
        border: 1px solid #2A3441
    }

    .btn-d {
        background: transparent;
        color: #FCA5A5;
        border: 1px solid #7F1D1D
    }

    .txt {
        width: 100%;
        box-sizing: border-box;
        background: #0E1116;
        border: 1px solid #2A3441;
        border-radius: 8px;
        padding: 8px;
        color: #E6EDF3;
        font: inherit;
        font-size: 13px;
        margin-top: 6px;
        min-height: 60px
    }

    .aksi form {
        display: inline-block;
        margin: 0 6px 8px 0
    }

    .aksi form.blok {
        display: block;
        max-width: 300px
    }

    .bad {
        color: #FCA5A5
    }

    .muted {
        color: #8B96A5
    }

    .errbox {
        background: #2A1517;
        border: 1px solid #7F1D1D;
        color: #FCA5A5;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 14px;
        margin-top: 18px
    }
</style>

<div style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap">
    <div>
        <div class="mono">{{ $kelompok->nama }} · daftar tugas</div>
        <h1 style="font-size:32px;margin:8px 0 0">Tugas</h1>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a class="btn btn-s" href="{{ route('verifikasi.index', $kelompok) }}">Verifikasi Kontribusi</a>
        @if ($bisaKelola)
        <a class="btn" href="{{ route('tugas.create', $kelompok) }}">+ Buat Tugas</a>
        @endif
    </div>
</div>

@if ($errors->has('umum'))
<div class="errbox">{{ $errors->first('umum') }}</div>
@endif

<div class="card" style="margin-top:22px;padding:0;overflow:auto">
    <table class="tbl">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Penanggung jawab</th>
                <th>Bobot</th>
                <th>Tenggat</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $item)
            @php $t = $item['tugas']; @endphp
            <tr>
                <td>{{ $t->judul }}</td>
                <td>{{ $t->penanggungJawab->name }}</td>
                <td>{{ $t->bobot }}</td>
                <td>
                    {{ optional($t->tenggat)->format('d/m/Y') }}
                    @if ($t->isTerlambat())
                    <div class="bad" style="font-size:12px">Terlambat</div>
                    @endif
                </td>
                <td>
                    <span class="pill">{{ \App\Models\Tugas::LABEL_STATUS[$t->status] ?? $t->status }}</span>
                    @if ($t->status === 'revisi' && $t->catatan_revisi)
                    <div style="font-size:12px;color:#FBBF24;margin-top:6px">Catatan: {{ $t->catatan_revisi }}</div>
                    @endif
                </td>
                <td class="aksi">
                    @foreach ($item['aksi'] as $a)
                    @if ($a['butuh_catatan'])
                    <form class="blok" method="POST" action="{{ route('tugas.transisi', $t) }}">
                        @csrf
                        <input type="hidden" name="event" value="{{ $a['event'] }}">
                        <textarea class="txt" name="catatan" placeholder="Tulis catatan revisi" required></textarea>
                        <button class="btn btn-d" type="submit" style="margin-top:6px">{{ $a['label'] }}</button>
                    </form>
                    @else
                    <form method="POST" action="{{ route('tugas.transisi', $t) }}">
                        @csrf
                        <input type="hidden" name="event" value="{{ $a['event'] }}">
                        <button class="btn btn-s" type="submit">{{ $a['label'] }}</button>
                    </form>
                    @endif
                    @endforeach

                    @can('create', [\App\Models\Kontribusi::class, $t])
                    <a class="btn btn-s" href="{{ route('kontribusi.create', $t) }}">Catat Kontribusi</a>
                    @endcan

                    @if ($bisaKelola && ! $t->isTutup())
                    <a class="btn btn-s" href="{{ route('tugas.edit', $t) }}">Ubah</a>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="muted">Belum ada tugas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<p class="muted" style="font-size:13px;margin-top:14px">
    Tugas yang sudah Selesai atau Dibatalkan tidak bisa dibuka lagi. Status Terlambat dihitung dari tenggat.
</p>
@endsection