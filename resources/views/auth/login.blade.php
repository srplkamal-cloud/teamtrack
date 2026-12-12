@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="card">
        <h1>Masuk</h1>
        <p class="muted">Gunakan akun kampus Anda.</p>

        @if (session('status'))
            <div class="ok" style="margin-top:18px">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="err" style="margin-top:18px">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            <label class="label" for="email">Email</label>
            <input class="input" id="email" type="email" name="email"
                   value="{{ old('email') }}" autocomplete="email" autofocus placeholder="nama@kampus.ac.id">

            <label class="label" for="password">Kata sandi</label>
            <input class="input" id="password" type="password" name="password"
                   autocomplete="current-password" placeholder="••••••••">

            <label class="check">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                Ingat saya
            </label>

            <button class="btn" type="submit">Masuk</button>
        </form>

        <p class="foot">Belum punya akun? <a href="{{ route('register') }}">Registrasi</a></p>
    </div>
@endsection
