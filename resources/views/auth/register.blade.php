@extends('layouts.auth')

@section('title', 'Registrasi')

@section('content')
    <div class="card">
        <h1>Registrasi</h1>
        <p class="muted">Akun baru akan berperan sebagai mahasiswa.</p>

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <label class="label" for="name">Nama lengkap</label>
            <input class="input" id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama sesuai KTM">
            @error('name') <div class="field-error">{{ $message }}</div> @enderror

            <label class="label" for="npm">NPM</label>
            <input class="input" id="npm" type="text" name="npm" value="{{ old('npm') }}" inputmode="numeric" maxlength="12" placeholder="12 digit NPM">
            @error('npm') <div class="field-error">{{ $message }}</div> @enderror

            <label class="label" for="email">Email kampus</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@kampus.ac.id">
            @error('email') <div class="field-error">{{ $message }}</div> @enderror

            <label class="label" for="password">Kata sandi</label>
            <input class="input" id="password" type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter">
            @error('password') <div class="field-error">{{ $message }}</div> @enderror

            <label class="label" for="password_confirmation">Ulangi kata sandi</label>
            <input class="input" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">

            <button class="btn" type="submit">Buat Akun</button>
        </form>

        <p class="foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
@endsection
