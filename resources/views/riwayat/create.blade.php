@extends('layouts.app')
@section('title', 'Catat riwayat')
@section('content')
<a href="{{ route('hewan.show', $hewan) }}" class="back">&larr; Kembali ke {{ $hewan->nama }}</a>
<div class="head"><h1>Catat riwayat {{ $hewan->nama }}</h1></div>
<div class="panel">
    <form action="{{ route('hewan.riwayat.store', $hewan) }}" method="POST">
        @csrf
        @include('riwayat._form')
        <a href="{{ route('hewan.show', $hewan) }}" class="btn ghost">Batal</a>
        <button type="submit" class="btn">Simpan riwayat</button>
    </form>
</div>
@endsection
