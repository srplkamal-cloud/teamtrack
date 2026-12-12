@extends('layouts.app')

@section('title', 'Verifikasi Kontribusi')

@section('content')
<style>
    .item {
        margin-top: 14px;
        padding: 16px 18px
    }

    .meta {
        font-size: 14px;
        color: #8B96A5;
        margin-top: 4px
    }

    .isi {
        font-size: 15px;
        margin: 10px 0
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
        cursor: pointer
    }

    .btn-d {
        display: inline-block;
        padding: 9px 14px;
        border-radius: 9px;
        font-weight: 700;
        font-size: 13px;
        background: transparent;
        color: #FCA5A5;
        border: 1px solid #7F1D1D;
        font-family: inherit;
        cursor: pointer
    }

    .txt,
    .sel {
        width: 100%;
        box-sizing: border-box;
        background: #0E1116;
        border: 1px solid #2A3441;
        border-radius: 8px;
        padding: 8px;
        color: #E6EDF3;
        font: inherit;
        font-size: 13px;
        margin-top: 6px
    }

    .txt {
        min-height: 56px
    }

    .aksi form {
        margin-top: 10px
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

    .okbox {
        background: #0F2A27;
        border: 1px solid #14532D;
        color: #5EEAD4;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 14px;
        margin-top: 18px
    }

    .muted {
        color: #8B96A5
    }

    h2 {
        font-size: 20px;
        margin: 34px 0 0
    }
</style>

<div class="mono">{{ $kelompok->nama }} · verifikasi</div>
<h1 style="font-size:32px;margin:8px 0 0">Verifikasi Kontribusi</h1>
<p class="muted" style="font-size:14px;margin-top:8px">
    Ketua memverifikasi atau menolak kontribusi anggota. Dosen pengampu memutuskan sanggahan.
</p>

@if (session('status'))
<div class="okbox">{{ session('status') }}</div>
@endif
@if ($errors->has('umum'))
<div class="errbox">{{ $errors->first('umum') }}</div>
@endif

{{-- 1. Menunggu verifikasi --}}
<h2>Menunggu verifikasi</h2>
@forelse ($menunggu as $k)
<div class="card item">
    <div>
        <b>{{ $k->user->name }}</b>
        <span class="pill" style="margin-left:6px">{{ $k->tugas->judul }}</span>
    </div>
    <div class="meta">{{ $k->tanggal->format('d/m/Y') }} · {{ $k->jam }} jam</div>
    <p class="isi">{{ $k->deskripsi }}</p>

    @if ($k->punyaBukti())
    @can('viewBukti', $k)
    <a href="{{ route('kontribusi.bukti', $k) }}" target="_blank" style="font-size:14px">Lihat bukti</a>
    @endcan
    @endif

    @can('verify', $k)
    <div class="aksi">
        <form method="POST" action="{{ route('kontribusi.verifikasi', $k) }}">
            @csrf
            <button class="btn" type="submit">Verifikasi</button>
        </form>
        <form method="POST" action="{{ route('kontribusi.tolak', $k) }}">
            @csrf
            <textarea class="txt" name="alasan" placeholder="Alasan penolakan (wajib, minimal 10 karakter)" required></textarea>
            <button class="btn-d" type="submit" style="margin-top:6px">Tolak</button>
        </form>
    </div>
    @endcan
</div>
@empty
<p class="muted" style="margin-top:14px">Tidak ada kontribusi yang menunggu verifikasi.</p>
@endforelse

{{-- 2. Ditolak atau disanggah --}}
<h2>Ditolak dan sanggahan</h2>
@forelse ($ditolak as $k)
<div class="card item">
    <div>
        <b>{{ $k->user->name }}</b>
        <span class="pill" style="margin-left:6px">{{ \App\Models\Kontribusi::LABEL_STATUS[$k->status] }}</span>
    </div>
    <div class="meta">{{ $k->tugas->judul }} · {{ $k->tanggal->format('d/m/Y') }} · {{ $k->jam }} jam</div>
    <p class="isi">
        <span class="muted">Alasan penolakan:</span> {{ $k->alasan_penolakan }}
    </p>

    @if ($k->batas_sanggahan)
    <div class="meta">Batas sanggahan: {{ $k->batas_sanggahan->format('d/m/Y H:i') }}</div>
    @endif

    @can('sanggah', $k)
    <div class="aksi">
        <form method="POST" action="{{ route('kontribusi.sanggah', $k) }}">
            @csrf
            <textarea class="txt" name="alasan" placeholder="Tulis alasan sanggahan (minimal 10 karakter)" required></textarea>
            <button class="btn" type="submit" style="margin-top:6px">Ajukan Sanggahan</button>
        </form>
    </div>
    @endcan
</div>
@empty
<p class="muted" style="margin-top:14px">Belum ada kontribusi yang ditolak.</p>
@endforelse

{{-- 3. Sanggahan menunggu keputusan dosen --}}
<h2>Sanggahan menunggu keputusan</h2>
@forelse ($sanggahan as $s)
<div class="card item">
    <div>
        <b>{{ $s->kontribusi->user->name }}</b>
        <span class="pill" style="margin-left:6px">{{ $s->kontribusi->tugas->judul }}</span>
    </div>
    <div class="meta">Diajukan {{ $s->created_at->format('d/m/Y H:i') }}</div>
    <p class="isi">
        <span class="muted">Alasan penolakan:</span> {{ $s->kontribusi->alasan_penolakan }}<br>
        <span class="muted">Alasan sanggahan:</span> {{ $s->alasan }}
    </p>

    @can('putusSanggahan', [$s->kontribusi, $s])
    <div class="aksi">
        <form method="POST" action="{{ route('sanggahan.putuskan', $s) }}">
            @csrf
            <select class="sel" name="keputusan" required>
                <option value="diterima">Terima sanggahan (kontribusi menjadi Terverifikasi)</option>
                <option value="ditolak">Tolak sanggahan (kontribusi menjadi Ditolak Final)</option>
            </select>
            <textarea class="txt" name="catatan" placeholder="Catatan keputusan (opsional)"></textarea>
            <button class="btn" type="submit" style="margin-top:6px">Simpan Keputusan</button>
        </form>
    </div>
    @endcan
</div>
@empty
<p class="muted" style="margin-top:14px">Tidak ada sanggahan yang menunggu keputusan.</p>
@endforelse
@endsection