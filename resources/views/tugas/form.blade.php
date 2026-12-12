@extends('layouts.app')

@section('title', $tugas->exists ? 'Ubah Tugas' : 'Buat Tugas')

@section('content')
    <style>
        .lbl{font-size:14px;color:#8B96A5;display:block;margin-top:18px}
        .inp{width:100%;box-sizing:border-box;background:#0E1116;border:1px solid #2A3441;border-radius:10px;padding:12px 14px;color:#E6EDF3;font:inherit;font-size:15px;margin-top:8px}
        .fe{font-size:13px;color:#FCA5A5;margin-top:6px}
        .errbox{background:#2A1517;border:1px solid #7F1D1D;color:#FCA5A5;border-radius:10px;padding:12px 14px;font-size:14px;margin-bottom:6px}
        .btn{display:inline-block;padding:12px 20px;border-radius:10px;font-weight:700;font-size:15px;background:#2DD4BF;color:#0E1116;border:0;font-family:inherit;cursor:pointer;margin-top:24px}
        .btn-s{display:inline-block;padding:12px 20px;border-radius:10px;font-weight:600;font-size:15px;border:1px solid #2A3441;color:#E6EDF3;margin-top:24px;margin-left:8px;text-decoration:none}
    </style>

    <div class="mono">{{ $kelompok->nama }} · tugas</div>
    <h1 style="font-size:32px;margin:8px 0 20px">{{ $tugas->exists ? 'Ubah Tugas' : 'Buat Tugas' }}</h1>

    <div class="card" style="max-width:560px">
        @if ($errors->any())
            <div class="errbox">{{ $errors->first() }}</div>
        @endif

        <form method="POST"
              action="{{ $tugas->exists ? route('tugas.update', $tugas) : route('tugas.store', $kelompok) }}">
            @csrf
            @if ($tugas->exists)
                @method('PUT')
            @endif

            <label class="lbl" for="judul">Judul</label>
            <input class="inp" id="judul" name="judul" maxlength="150" value="{{ old('judul', $tugas->judul) }}">

            <label class="lbl" for="bobot">Bobot (1 sampai 5)</label>
            <select class="inp" id="bobot" name="bobot">
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" @selected(old('bobot', $tugas->bobot) == $i)>{{ $i }}</option>
                @endfor
            </select>

            <label class="lbl" for="tenggat">Tenggat</label>
            <input class="inp" id="tenggat" type="date" name="tenggat" min="{{ now()->format('Y-m-d') }}"
                   value="{{ old('tenggat', optional($tugas->tenggat)->format('Y-m-d')) }}">

            <label class="lbl" for="penanggung_jawab_id">Penanggung jawab</label>
            <select class="inp" id="penanggung_jawab_id" name="penanggung_jawab_id">
                @foreach ($anggota as $a)
                    <option value="{{ $a->id }}" @selected(old('penanggung_jawab_id', $tugas->penanggung_jawab_id) == $a->id)>
                        {{ $a->name }}
                    </option>
                @endforeach
            </select>

            <button class="btn" type="submit">Simpan</button>
            <a class="btn-s" href="{{ route('kelompok.tugas', $kelompok) }}">Batal</a>
        </form>
    </div>
@endsection
