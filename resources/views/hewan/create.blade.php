@extends('layouts.app')
@section('title', 'Tambah hewan')
@section('content')
<a href="{{ route('hewan.index') }}" class="back">&larr; Kembali ke daftar</a>
<div class="head"><h1>Tambah hewan</h1></div>
<div class="panel">
    <form action="{{ route('hewan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('hewan._form')
        <a href="{{ route('hewan.index') }}" class="btn ghost">Batal</a>
        <button type="submit" class="btn">Simpan hewan</button>
    </form>
</div>
@endsection
