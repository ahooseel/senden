@extends('layouts.guest')

@section('title', 'Daftar')
@section('panel_title', 'Mulai catat kiriman pertama kamu.')
@section('panel_text', 'Buat akun pengelola untuk mencatat dan memantau barang yang diantar dalam kota Banda Aceh.')

@section('panel_extra')
    <ul class="panel-list">
        <li>
            <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Kode resi dibuat otomatis untuk tiap kiriman
        </li>
        <li>
            <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Pantau status dari menunggu sampai selesai
        </li>
        <li>
            <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
            Khusus pengantaran dalam kota Banda Aceh
        </li>
    </ul>
@endsection

@section('content')
    <h2>Buat akun</h2>
    <p class="lead">Isi data di bawah, lalu kamu langsung masuk.</p>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <div class="field">
            <label for="name">Nama lengkap</label>
            <input id="name" class="input" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
        </div>
        <div class="field">
            <label for="password">Kata sandi</label>
            <div class="pass">
                <input id="password" class="input" type="password" name="password" autocomplete="new-password" required>
                <button type="button" data-toggle-pass>Lihat</button>
            </div>
            <p class="hint">Minimal 6 karakter.</p>
        </div>
        <div class="field">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" class="input" type="password" name="password_confirmation" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Daftar dan masuk</button>
    </form>

    <p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
