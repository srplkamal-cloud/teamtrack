<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        .sub { color: #555; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 5px 6px; text-align: left; vertical-align: top; }
        th { background: #eee; }
        .angka { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Kontribusi Kelompok: {{ $kelompok->nama }}</h1>
    <div class="sub">Proyek: {{ $kelompok->proyek->nama ?? '-' }} · Dibuat {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>NPM</th>
                <th>Peran</th>
                <th class="angka">Jam terverifikasi</th>
                <th class="angka">Persen kontribusi</th>
                <th class="angka">Rata-rata peer review</th>
                <th class="angka">Nilai akhir</th>
                <th class="angka">Nilai dosen</th>
                <th>Umpan balik</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rekap as $r)
                <tr>
                    <td>{{ $r['nama'] }}</td>
                    <td>{{ $r['npm'] ?? '-' }}</td>
                    <td>{{ $r['peran'] }}</td>
                    <td class="angka">{{ number_format($r['jam'], 1, ',', '.') }}</td>
                    <td class="angka">{{ number_format($r['persen'], 1, ',', '.') }}%</td>
                    <td class="angka">{{ $r['rata_peer'] !== null ? number_format($r['rata_peer'], 2, ',', '.') : '-' }}</td>
                    <td class="angka">{{ $r['nilai_akhir'] !== null ? number_format($r['nilai_akhir'], 2, ',', '.') : '-' }}</td>
                    <td class="angka">{{ $r['nilai_dosen'] !== null ? number_format($r['nilai_dosen'], 2, ',', '.') : '-' }}</td>
                    <td>{{ $r['umpan_balik'] ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
