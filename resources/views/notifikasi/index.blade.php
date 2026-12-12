@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <div>
            <div class="mono">notifikasi</div>
            <h1 style="font-size:28px;margin:6px 0 0">Notifikasi</h1>
        </div>
        @if ($notifikasi->whereNull('dibaca_at')->count() > 0)
            <form method="POST" action="{{ route('notifikasi.baca_semua') }}">
                @csrf
                <button class="btn-s" type="submit">Tandai semua sudah dibaca</button>
            </form>
        @endif
    </div>

    <div style="margin-top:22px;display:grid;gap:12px">
        @forelse ($notifikasi as $n)
            <div class="card" style="display:flex;justify-content:space-between;gap:16px;align-items:flex-start;{{ $n->dibaca_at ? '' : 'border-color:#2DD4BF' }}">
                <div>
                    <div style="font-weight:700">
                        {{ $n->judul }}
                        @unless ($n->dibaca_at)
                            <span class="pill" style="color:#2DD4BF;margin-left:6px">baru</span>
                        @endunless
                    </div>
                    <div class="muted" style="font-size:14px;margin-top:4px">{{ $n->pesan }}</div>
                    <div class="muted" style="font-size:12px;margin-top:6px">{{ $n->created_at->diffForHumans() }}</div>
                </div>
                <form method="POST" action="{{ route('notifikasi.baca', $n) }}">
                    @csrf
                    <button class="btn-s" type="submit">{{ $n->url ? 'Buka' : 'Tandai dibaca' }}</button>
                </form>
            </div>
        @empty
            <p class="muted">Belum ada notifikasi.</p>
        @endforelse
    </div>
@endsection
