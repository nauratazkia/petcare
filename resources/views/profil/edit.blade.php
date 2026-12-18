@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<div class="head">
    <div>
        <h1>Profil akun</h1>
        <p class="sub">{{ $jumlahHewan }} hewan tercatat, bergabung sejak {{ $user->created_at->translatedFormat('d F Y') }}.</p>
    </div>
</div>

<div class="panel">
    <form action="{{ route('profil.update') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="field">
            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <h2 style="font-size:18px;margin:24px 0 4px">Ganti password</h2>
        <p class="sub" style="margin-bottom:14px;font-size:14px">Kosongkan jika tidak ingin mengganti.</p>
        <div class="field">
            <label for="password_lama">Password lama</label>
            <input id="password_lama" type="password" name="password_lama" autocomplete="current-password">
        </div>
        <div class="two">
            <div class="field">
                <label for="password_baru">Password baru</label>
                <input id="password_baru" type="password" name="password_baru" autocomplete="new-password">
            </div>
            <div class="field">
                <label for="password_baru_confirmation">Ulangi password baru</label>
                <input id="password_baru_confirmation" type="password" name="password_baru_confirmation" autocomplete="new-password">
            </div>
        </div>
        <button type="submit" class="btn">Simpan profil</button>
    </form>
</div>
@endsection
