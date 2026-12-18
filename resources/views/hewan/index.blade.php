@extends('layouts.app')
@section('title', 'Hewan saya')
@section('content')
<div class="head">
    <h1>Hewan saya</h1>
    <a href="{{ route('hewan.create') }}" class="btn">Tambah hewan</a>
</div>

<form method="GET" action="{{ route('hewan.index') }}" class="toolbar">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama hewan" aria-label="Cari nama hewan">
    <select name="jenis" aria-label="Filter jenis">
        <option value="">Semua jenis</option>
        @foreach ($daftarJenis as $jenis)
            <option value="{{ $jenis }}" @selected(request('jenis') === $jenis)>{{ $jenis }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn">Cari</button>
</form>

@if ($hewans->isEmpty())
    <div class="empty">
        @if (request('q') || request('jenis'))
            <p>Tidak ada hewan yang cocok. Coba kata kunci atau jenis lain.</p>
        @else
            <p style="margin-bottom:12px">Belum ada hewan yang tercatat.</p>
            <a href="{{ route('hewan.create') }}" class="btn">Tambah hewan pertama</a>
        @endif
    </div>
@else
    <div class="grid">
        @foreach ($hewans as $hewan)
            @include('hewan._kartu', ['hewan' => $hewan])
        @endforeach
    </div>

    <div class="pager">
        @if ($hewans->previousPageUrl())
            <a href="{{ $hewans->previousPageUrl() }}">Sebelumnya</a>
        @else
            <span></span>
        @endif
        <span>Halaman {{ $hewans->currentPage() }} dari {{ $hewans->lastPage() }}</span>
        @if ($hewans->nextPageUrl())
            <a href="{{ $hewans->nextPageUrl() }}">Berikutnya</a>
        @else
            <span></span>
        @endif
    </div>
@endif
@endsection
