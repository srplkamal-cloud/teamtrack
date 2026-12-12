@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
    <style>
        .tbl{width:100%;border-collapse:collapse;font-size:14px}
        .tbl th{text-align:left;font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#8B96A5;font-weight:500;padding:11px 12px;border-bottom:1px solid #222A35}
        .tbl td{padding:12px;border-bottom:1px solid #222A35;vertical-align:middle}
        .inp,.sel{box-sizing:border-box;background:#0E1116;border:1px solid #2A3441;border-radius:9px;padding:9px 12px;color:#E6EDF3;font:inherit;font-size:14px}
        .btn{display:inline-block;padding:9px 14px;border-radius:9px;font-weight:700;font-size:13px;background:#2DD4BF;color:#0E1116;border:0;font-family:inherit;cursor:pointer}
        .btn-s{background:transparent;color:#E6EDF3;border:1px solid #2A3441}
        .btn-d{background:transparent;color:#FCA5A5;border:1px solid #7F1D1D}
        .okbox{background:#0F2A27;border:1px solid #14532D;color:#5EEAD4;border-radius:10px;padding:12px 14px;font-size:14px;margin-top:18px}
        .errbox{background:#2A1517;border:1px solid #7F1D1D;color:#FCA5A5;border-radius:10px;padding:12px 14px;font-size:14px;margin-top:18px}
        .muted{color:#8B96A5}
        .aktif{color:#34D399}
        .nonaktif{color:#8B96A5}
    </style>

    <div class="mono">admin · kelola pengguna</div>
    <h1 style="font-size:32px;margin:8px 0 14px">Kelola Pengguna</h1>

    <form method="GET" action="{{ route('pengguna.index') }}" style="display:flex;gap:8px;max-width:560px">
        <input class="inp" style="flex:1" name="q" value="{{ $q }}" placeholder="Cari nama, email, atau NPM">
        <button class="btn btn-s" type="submit">Cari</button>
    </form>

    @if (session('status'))
        <div class="okbox">{{ session('status') }}</div>
    @endif
    @if ($errors->has('umum'))
        <div class="errbox">{{ $errors->first('umum') }}</div>
    @endif

    <div class="card" style="margin-top:18px;padding:0;overflow:auto">
        <table class="tbl">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>NPM</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td class="muted">{{ $u->email }}</td>
                        <td>{{ $u->npm ?? '—' }}</td>
                        <td>
                            <form method="POST" action="{{ route('pengguna.peran', $u) }}" style="display:flex;gap:6px">
                                @csrf
                                <select class="sel" name="peran">
                                    @foreach (['mahasiswa', 'dosen', 'admin'] as $peran)
                                        <option value="{{ $peran }}" @selected($u->role === $peran)>{{ $peran }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-s" type="submit">Simpan</button>
                            </form>
                        </td>
                        <td class="{{ $u->is_active ? 'aktif' : 'nonaktif' }}">
                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                        </td>
                        <td>
                            <form method="POST" action="{{ route('pengguna.status', $u) }}">
                                @csrf
                                <input type="hidden" name="aktif" value="{{ $u->is_active ? '0' : '1' }}">
                                @if ($u->is_active)
                                    <button class="btn btn-d" type="submit">Nonaktifkan</button>
                                @else
                                    <button class="btn btn-s" type="submit">Aktifkan</button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">Tidak ada pengguna yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
