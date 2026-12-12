@extends('layouts.app')

@section('title', 'Gabung Kelompok')

@section('content')
    <style>
        .inp{width:100%;max-width:420px;box-sizing:border-box;background:#0E1116;border:1px solid #2A3441;border-radius:10px;padding:12px 14px;color:#E6EDF3;font:inherit;font-size:15px;margin-top:8px;text-transform:uppercase;letter-spacing:.1em}
        .btn{display:inline-block;padding:12px 20px;border-radius:10px;font-weight:700;font-size:15px;background:#2DD4BF;color:#0E1116;border:0;font-family:inherit;cursor:pointer;margin-top:14px}
        .item{margin-top:12px;padding:16px 18px}
        .pill{display:inline-block;font-family:'JetBrains Mono',monospace;font-size:11px;padding:3px 8px;border-radius:6px;background:#1B2430;color:#818CF8;margin-left:6px}
        .okbox{background:#0F2A27;border:1px solid #14532D;color:#5EEAD4;border-radius:10px;padding:12px 14px;font-size:14px;margin-top:18px}
        .errbox{background:#2A1517;border:1px solid #7F1D1D;color:#FCA5A5;border-radius:10px;padding:12px 14px;font-size:14px;margin-top:18px}
        .muted{color:#8B96A5}
    </style>

    <div class="mono">mahasiswa · gabung kelompok</div>
    <h1 style="font-size:32px;margin:8px 0 6px">Gabung Kelompok</h1>
    <p class="muted" style="margin:0">Masukkan kode undangan dari ketua atau dosen pengampu.</p>

    @if (session('status'))
        <div class="okbox">{{ session('status') }}</div>
    @endif
    @if ($errors->has('umum'))
        <div class="errbox">{{ $errors->first('umum') }}</div>
    @endif

    <div class="card" style="margin-top:22px;max-width:560px">
        <form method="POST" action="{{ route('gabung.store') }}">
            @csrf
            <label for="kode" class="muted" style="font-size:14px">Kode undangan</label><br>
            <input class="inp" id="kode" name="kode" maxlength="8" placeholder="contoh: AB12CD34"
                   value="{{ old('kode') }}" required>
            <br>
            <button class="btn" type="submit">Gabung</button>
        </form>
    </div>

    <h2 style="font-size:18px;margin:30px 0 0">Kelompok yang masih punya slot</h2>
    @forelse ($terbuka as $k)
        <div class="card item">
            <b>{{ $k->nama }}</b>
            <span class="pill">{{ $k->proyek->nama ?? '-' }}</span>
            <div class="muted" style="font-size:13px;margin-top:4px">
                {{ $k->anggota_count }} dari {{ $k->kapasitas }} anggota
            </div>
        </div>
    @empty
        <p class="muted" style="margin-top:12px">Belum ada kelompok yang terbuka.</p>
    @endforelse
@endsection
