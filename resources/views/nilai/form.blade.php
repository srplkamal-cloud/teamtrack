@extends('layouts.app')

@section('title', 'Beri Nilai')

@section('content')
    <style>
        .tbl{width:100%;border-collapse:collapse;font-size:14px}
        .tbl th{text-align:left;font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#8B96A5;font-weight:500;padding:11px 12px;border-bottom:1px solid #222A35}
        .tbl td{padding:12px;border-bottom:1px solid #222A35;vertical-align:top}
        .inp{width:100%;box-sizing:border-box;background:#0E1116;border:1px solid #2A3441;border-radius:8px;padding:8px;color:#E6EDF3;font:inherit;font-size:13px}
        .btn{display:inline-block;padding:12px 20px;border-radius:10px;font-weight:700;font-size:15px;background:#2DD4BF;color:#0E1116;border:0;font-family:inherit;cursor:pointer;margin-top:18px}
        .okbox{background:#0F2A27;border:1px solid #14532D;color:#5EEAD4;border-radius:10px;padding:12px 14px;font-size:14px;margin-top:18px}
        .errbox{background:#2A1517;border:1px solid #7F1D1D;color:#FCA5A5;border-radius:10px;padding:12px 14px;font-size:14px;margin-top:18px}
        .muted{color:#8B96A5}
    </style>

    <div class="mono">{{ $kelompok->nama }} · penilaian</div>
    <h1 style="font-size:32px;margin:8px 0 6px">Beri Nilai dan Umpan Balik</h1>
    <p class="muted" style="font-size:14px;margin:0">
        Nilai akhir = 70% kontribusi + 30% rata-rata peer review. Nilai akhir kosong sampai ada peer review.
    </p>

    @if (session('status'))
        <div class="okbox">{{ session('status') }}</div>
    @endif
    @if ($errors->has('umum'))
        <div class="errbox">{{ $errors->first('umum') }}</div>
    @endif

    <form method="POST" action="{{ route('nilai.store', $kelompok) }}">
        @csrf
        <div class="card" style="margin-top:22px;padding:0;overflow:auto">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jam</th>
                        <th>Kontribusi</th>
                        <th>Peer</th>
                        <th>Nilai akhir</th>
                        <th>Nilai dosen (0 sampai 100)</th>
                        <th>Umpan balik</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rekap as $r)
                        <tr>
                            <td>{{ $r['nama'] }}<div class="muted" style="font-size:12px">{{ $r['peran'] }}</div></td>
                            <td>{{ $r['jam'] }}</td>
                            <td>{{ $r['persen'] }}%</td>
                            <td>{{ $r['rata_peer'] !== null ? $r['rata_peer'] : '—' }}</td>
                            <td>{{ $r['nilai_akhir'] !== null ? $r['nilai_akhir'] : '—' }}</td>
                            <td style="min-width:120px">
                                <input class="inp" type="number" name="items[{{ $r['user_id'] }}][nilai_dosen]"
                                       min="0" max="100" step="0.01" value="{{ old("items.{$r['user_id']}.nilai_dosen", $r['nilai_dosen']) }}">
                            </td>
                            <td style="min-width:220px">
                                <textarea class="inp" name="items[{{ $r['user_id'] }}][umpan_balik]" rows="3">{{ old("items.{$r['user_id']}.umpan_balik", $r['umpan_balik']) }}</textarea>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button class="btn" type="submit">Simpan Nilai dan Umpan Balik</button>
    </form>
@endsection
