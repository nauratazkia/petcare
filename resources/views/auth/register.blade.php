@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="panel narrow">
    <h1 style="font-size:26px;margin-bottom:4px">Buat akun</h1>
    <p class="sub" style="margin-bottom:20px">Gratis, cukup beberapa detik.</p>

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="field">
            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            <small>Minimal 8 karakter.</small>
        </div>
        <div class="field">
            <label for="password_confirmation">Ulangi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>
        <button type="submit" class="btn" style="width:100%">Daftar</button>
    </form>
    <p class="sub" style="margin-top:16px">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
