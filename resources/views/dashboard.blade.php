@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mono">dashboard</div>
    <h1 style="font-size:32px;margin:8px 0 18px">Selamat datang, {{ auth()->user()->name }}</h1>
    <div class="card">
        <p style="margin:0;color:#8B96A5">
            Login berhasil. Halaman dashboard progres, tugas, kontribusi, dan peer review akan dibuat di tahap berikutnya.
        </p>
    </div>
@endsection
