@extends('layouts.app')
@section('title', 'Ubah data hewan')
@section('content')
<a href="{{ route('hewan.show', $hewan) }}" class="back">&larr; Kembali ke detail</a>
<div class="head"><h1>Ubah data {{ $hewan->nama }}</h1></div>
<div class="panel">
    <form action="{{ route('hewan.update', $hewan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('hewan._form')
        <a href="{{ route('hewan.show', $hewan) }}" class="btn ghost">Batal</a>
        <button type="submit" class="btn">Simpan perubahan</button>
    </form>
</div>
@endsection
