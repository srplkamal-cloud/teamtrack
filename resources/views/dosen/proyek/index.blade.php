@extends('layouts.app')

@section('title', 'Kelola Proyek')

@section('content')
    <style>
        .inp{width:100%;box-sizing:border-box;background:#0E1116;border:1px solid #2A3441;border-radius:10px;padding:10px 12px;color:#E6EDF3;font:inherit;font-size:14px;margin-top:6px}
        .lbl{font-size:13px;color:#8B96A5;display:block;margin-top:12px}
        .btn{display:inline-block;padding:10px 16px;border-radius:9px;font-weight:700;font-size:14px;background:#2DD4BF;color:#0E1116;border:0;font-family:inherit;cursor:pointer;margin-top:12px}
        .pill{display:inline-block;font-family:'JetBrains Mono',monospace;font-size:11px;padding:3px 8px;border-radius:6px;background:#1B2430;color:#818CF8}
        .kode{font-family:'JetBrains Mono',monospace;font-size:13px;color:#2DD4BF}
        .okbox{background:#0F2A27;border:1px solid #14532D;color:#5EEAD4;border-radius:10px;padding:12px 14px;font-size:14px;margin-top:18px}
        .errbox{background:#2A1517;border:1px solid #7F1D1D;color:#FCA5A5;border-radius:10px;padding:12px 14px;font-size:14px;margin-top:18px}
        .muted{color:#8B96A5}
        h2{font-size:20px;margin:30px 0 0}
    </style>

    <div class="mono">dosen · kelola proyek dan kelompok</div>
    <h1 style="font-size:32px;margin:8px 0 6px">Proyek dan Kelompok</h1>
    <p class="muted" style="margin:0">Kode undangan diberikan ke mahasiswa agar mereka bisa bergabung sendiri.</p>

    @if (session('status'))
        <div class="okbox">{{ session('status') }}</div>
    @endif
    @if ($errors->has('umum'))
        <div class="errbox">{{ $errors->first('umum') }}</div>
    @endif

    @forelse ($mataKuliah as $mk)
        <h2>{{ $mk->kode }} · {{ $mk->nama }}</h2>

        @foreach ($proyek->where('mata_kuliah_id', $mk->id) as $p)
            <div class="card" style="margin-top:14px;padding:18px 20px">
                <b style="font-size:16px">{{ $p->nama }}</b>

                @forelse (($kelompokPerProyek[$p->id] ?? collect()) as $k)
                    <div style="margin-top:10px;padding-top:10px;border-top:1px solid #222A35">
                        {{ $k->nama }}
                        <span class="pill">{{ $k->anggota_count }}/{{ $k->kapasitas }} anggota</span>
                        <div style="font-size:13px;margin-top:4px">
                            Kode undangan: <span class="kode">{{ $k->kode_undangan }}</span>
                        </div>
                    </div>
                @empty
                    <p class="muted" style="font-size:14px;margin-top:8px">Belum ada kelompok.</p>
                @endforelse

                <form method="POST" action="{{ route('proyek.kelompok.store', $p) }}" style="margin-top:14px">
                    @csrf
                    <label class="lbl">Nama kelompok (maks. 50 karakter)</label>
                    <input class="inp" name="nama" maxlength="50" required value="{{ old('nama') }}">
                    <label class="lbl">Kapasitas (2 sampai 6 anggota)</label>
                    <input class="inp" type="number" name="kapasitas" min="2" max="6" value="{{ old('kapasitas', 4) }}" required>
                    <button class="btn" type="submit">Tambah Kelompok</button>
                </form>
            </div>
        @endforeach
    @empty
        <p class="muted" style="margin-top:14px">Anda belum mengampu mata kuliah.</p>
    @endforelse

    <div class="card" style="margin-top:30px;padding:18px 20px">
        <b style="font-size:16px">Buat proyek baru</b>
        <form method="POST" action="{{ route('proyek.store') }}">
            @csrf
            <label class="lbl">Mata kuliah</label>
            <select class="inp" name="mata_kuliah_id" required>
                @foreach ($mataKuliah as $mk)
                    <option value="{{ $mk->id }}">{{ $mk->kode }} · {{ $mk->nama }}</option>
                @endforeach
            </select>
            <label class="lbl">Nama proyek</label>
            <input class="inp" name="nama" maxlength="150" required value="{{ old('nama') }}">
            <button class="btn" type="submit">Buat Proyek</button>
        </form>
    </div>
@endsection
