@extends('layouts.app')

@section('title', 'Catat Kontribusi')

@section('content')
    <style>
        .lbl{font-size:14px;color:#8B96A5;display:block;margin-top:18px}
        .inp{width:100%;box-sizing:border-box;background:#0E1116;border:1px solid #2A3441;border-radius:10px;padding:12px 14px;color:#E6EDF3;font:inherit;font-size:15px;margin-top:8px}
        .errbox{background:#2A1517;border:1px solid #7F1D1D;color:#FCA5A5;border-radius:10px;padding:12px 14px;font-size:14px;margin-bottom:6px}
        .btn{display:inline-block;padding:12px 20px;border-radius:10px;font-weight:700;font-size:15px;background:#2DD4BF;color:#0E1116;border:0;font-family:inherit;cursor:pointer;margin-top:24px}
        .btn-s{display:inline-block;padding:12px 20px;border-radius:10px;font-weight:600;font-size:15px;border:1px solid #2A3441;color:#E6EDF3;margin-top:24px;margin-left:8px}
        .muted{color:#8B96A5}
    </style>

    <div class="mono">{{ $tugas->kelompok->nama }} · catat kontribusi</div>
    <h1 style="font-size:32px;margin:8px 0 6px">Catat Kontribusi</h1>
    <p class="muted" style="margin:0 0 20px">
        Tugas: <b style="color:#E6EDF3">{{ $tugas->judul }}</b> ·
        Status: {{ \App\Models\Tugas::LABEL_STATUS[$tugas->status] ?? $tugas->status }}
    </p>

    <div class="card" style="max-width:600px">
        @if ($errors->any())
            <div class="errbox">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('kontribusi.store', $tugas) }}" enctype="multipart/form-data">
            @csrf

            <label class="lbl" for="tanggal">Tanggal kerja</label>
            <input class="inp" id="tanggal" type="date" name="tanggal" max="{{ now()->format('Y-m-d') }}"
                   value="{{ old('tanggal', now()->format('Y-m-d')) }}">

            <label class="lbl" for="jam">Jam kerja</label>
            <input class="inp" id="jam" type="number" name="jam" step="0.5" min="0.5" max="24"
                   value="{{ old('jam') }}" placeholder="contoh: 2.5">

            <label class="lbl" for="deskripsi">Deskripsi pekerjaan</label>
            <textarea class="inp" id="deskripsi" name="deskripsi" rows="4" placeholder="Apa yang Anda kerjakan?">{{ old('deskripsi') }}</textarea>

            <label class="lbl" for="bukti">Bukti (opsional, JPG, PNG, atau PDF, maks. 5 MB)</label>
            <input class="inp" id="bukti" type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf">

            <button class="btn" type="submit">Ajukan Kontribusi</button>
            <a class="btn-s" href="{{ route('kelompok.tugas', $tugas->kelompok) }}">Batal</a>
        </form>

        <p class="muted" style="font-size:13px;margin-top:16px">
            Setelah diajukan, status menjadi Diajukan dan menunggu verifikasi ketua kelompok.
        </p>
    </div>
@endsection
