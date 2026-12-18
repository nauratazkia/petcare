@extends('layouts.app')
@section('title', 'Ubah riwayat')
@section('content')
<a href="{{ route('hewan.show', $hewan) }}" class="back">&larr; Kembali ke {{ $hewan->nama }}</a>
<div class="head"><h1>Ubah riwayat {{ $hewan->nama }}</h1></div>
<div class="panel">
    <form action="{{ route('riwayat.update', $riwayat) }}" method="POST">
        @csrf
        @method('PUT')
        @include('riwayat._form')
        <a href="{{ route('hewan.show', $hewan) }}" class="btn ghost">Batal</a>
        <button type="submit" class="btn">Simpan perubahan</button>
    </form>
</div>
@endsection
