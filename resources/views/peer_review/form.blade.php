@extends('layouts.app')

@section('title', 'Peer Review')

@section('content')
    <style>
        .lbl{font-size:14px;color:#8B96A5;display:block;margin-top:14px}
        .inp{width:100%;box-sizing:border-box;background:#0E1116;border:1px solid #2A3441;border-radius:10px;padding:10px 12px;color:#E6EDF3;font:inherit;font-size:15px;margin-top:6px}
        .btn{display:inline-block;padding:12px 20px;border-radius:10px;font-weight:700;font-size:15px;background:#2DD4BF;color:#0E1116;border:0;font-family:inherit;cursor:pointer;margin-top:20px}
        .pill{display:inline-block;font-family:'JetBrains Mono',monospace;font-size:11px;padding:3px 8px;border-radius:6px;background:#1B2430;color:#5EEAD4;margin-left:6px}
        .okbox{background:#0F2A27;border:1px solid #14532D;color:#5EEAD4;border-radius:10px;padding:12px 14px;font-size:14px;margin-top:18px}
        .errbox{background:#2A1517;border:1px solid #7F1D1D;color:#FCA5A5;border-radius:10px;padding:12px 14px;font-size:14px;margin-top:18px}
        .muted{color:#8B96A5}
    </style>

    <div class="mono">{{ $kelompok->nama }} · peer review</div>
    <h1 style="font-size:32px;margin:8px 0 6px">Peer Review</h1>
    <p class="muted" style="margin:0 0 6px">
        Beri skor 1 sampai 5 untuk setiap rekan. Penilaian ini tidak anonim, jadi nama Anda terlihat oleh rekan.
    </p>

    @if (session('status'))
        <div class="okbox">{{ session('status') }}</div>
    @endif
    @if ($errors->has('umum'))
        <div class="errbox">{{ $errors->first('umum') }}</div>
    @endif

    <form method="POST" action="{{ route('peer_review.store', $kelompok) }}">
        @csrf

        @forelse ($rekan as $r)
            @php $lama = $sudahDinilai->get($r->id); @endphp
            <div class="card" style="margin-top:14px;padding:16px 18px">
                <div>
                    <b>{{ $r->name }}</b>
                    @if ($lama)
                        <span class="pill">Sudah dinilai</span>
                    @endif
                </div>

                <label class="lbl" for="skor-{{ $r->id }}">Skor (1 sampai 5)</label>
                <select class="inp" id="skor-{{ $r->id }}" name="nilai[{{ $r->id }}][skor]" required>
                    <option value="">Pilih skor</option>
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" @selected((string) old("nilai.{$r->id}.skor", $lama?->skor) === (string) $i)>{{ $i }}</option>
                    @endfor
                </select>

                <label class="lbl" for="komentar-{{ $r->id }}">Komentar (opsional)</label>
                <textarea class="inp" id="komentar-{{ $r->id }}" name="nilai[{{ $r->id }}][komentar]" rows="2">{{ old("nilai.{$r->id}.komentar", $lama?->komentar) }}</textarea>
            </div>
        @empty
            <p class="muted" style="margin-top:14px">Belum ada rekan lain di kelompok ini.</p>
        @endforelse

        @if ($rekan->isNotEmpty())
            <button class="btn" type="submit">Simpan Peer Review</button>
        @endif
    </form>
@endsection
