@extends('layouts.app')

@section('title', 'Periode Peer Review')

@section('content')
    <div class="mono">dosen · periode peer review</div>
    <h1 style="font-size:28px;margin:6px 0 14px">Periode Peer Review · {{ $kelompok->nama }}</h1>

    <div class="card" style="max-width:560px">
        <p style="margin:0 0 14px">
            Status saat ini:
            @if ($kelompok->peer_review_dibuka)
                <span class="pill" style="color:#34D399">Dibuka</span>
            @else
                <span class="pill">Ditutup</span>
            @endif
        </p>

        <p class="muted" style="font-size:14px;margin:0 0 18px">
            Saat dibuka, setiap anggota kelompok mendapat notifikasi dan bisa mengisi peer review.
            Saat ditutup, form tidak bisa diisi lagi.
        </p>

        @if ($kelompok->peer_review_dibuka)
            <form method="POST" action="{{ route('peer_review.tutup', $kelompok) }}">
                @csrf
                <button class="btn-s" type="submit">Tutup periode</button>
            </form>
        @else
            <form method="POST" action="{{ route('peer_review.buka', $kelompok) }}">
                @csrf
                <button class="btn" type="submit">Buka periode</button>
            </form>
        @endif
    </div>
@endsection
