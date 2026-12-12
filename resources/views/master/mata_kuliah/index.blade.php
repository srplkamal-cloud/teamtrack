@extends('layouts.app')

@section('title', 'Data Master Mata Kuliah')

@section('content')
    <style>
        .inp { box-sizing:border-box; width:100%; background:#0E1116; border:1px solid #2A3441; border-radius:9px; padding:10px 12px; color:#E6EDF3; font:inherit; font-size:14px; }
        .lbl { font-size:13px; color:#8B96A5; display:block; margin-top:12px; }
    </style>

    <div class="mono">admin · data master</div>
    <h1 style="font-size:28px;margin:6px 0 14px">Mata Kuliah</h1>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="errbox">{{ $errors->first() }}</div>
    @endif

    <div class="card" style="padding:0;overflow:auto">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Dosen pengampu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mataKuliah as $mk)
                    <tr>
                        <td class="mono" style="color:#E6EDF3">{{ $mk->kode }}</td>
                        <td>{{ $mk->nama }}</td>
                        <td class="muted">{{ $daftarDosen[$mk->dosen_id] ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="muted">Belum ada mata kuliah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card" style="margin-top:24px;max-width:520px">
        <b>Tambah mata kuliah</b>
        @if ($namaDosen->isEmpty())
            <p class="muted" style="font-size:14px">Belum ada akun dosen. Ubah peran pengguna menjadi dosen di Kelola Pengguna terlebih dahulu.</p>
        @else
            <form method="POST" action="{{ route('master.mata_kuliah.store') }}">
                @csrf
                <label class="lbl">Kode (maks. 20 karakter)</label>
                <input class="inp" name="kode" maxlength="20" required value="{{ old('kode') }}">
                <label class="lbl">Nama mata kuliah</label>
                <input class="inp" name="nama" maxlength="150" required value="{{ old('nama') }}">
                <label class="lbl">Dosen pengampu</label>
                <select class="inp" name="dosen_id" required>
                    @foreach ($namaDosen as $d)
                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                    @endforeach
                </select>
                <button class="btn" type="submit" style="margin-top:14px">Simpan</button>
            </form>
        @endif
    </div>
@endsection
