@extends('layouts.guest')

@section('title', 'Masuk')
@section('panel_title', 'Antaran dalam kota, tercatat rapi.')
@section('panel_text', 'Catat titik jemput, tujuan, dan ongkos tiap kiriman di satu tempat.')

@section('content')
    <h2>Masuk ke Senden</h2>
    <p class="lead">Pakai email dan kata sandi akun kamu.</p>

    <form action="{{ route('login.attempt') }}" method="POST">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
        </div>
        <div class="field">
            <label for="password">Kata sandi</label>
            <div class="pass">
                <input id="password" class="input" type="password" name="password" autocomplete="current-password" required>
                <button type="button" data-toggle-pass>Lihat</button>
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>

    <p class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
@endsection
