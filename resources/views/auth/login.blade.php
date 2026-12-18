@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="panel narrow">
    <h1 style="font-size:26px;margin-bottom:4px">Masuk ke PetCare</h1>
    <p class="sub" style="margin-bottom:20px">Catat dan pantau hewan peliharaanmu.</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>
        <label style="display:flex;gap:8px;align-items:center;margin-bottom:16px;font-size:14px">
            <input type="checkbox" name="ingat" value="1" style="width:auto"> Ingat saya
        </label>
        <button type="submit" class="btn" style="width:100%">Masuk</button>
    </form>
    <p class="sub" style="margin-top:16px">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</div>
@endsection
