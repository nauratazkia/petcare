@extends('layouts.app')
@section('title', 'Ringkasan')
@section('content')
<div class="head">
    <div>
        <h1>Halo, {{ auth()->user()->name }}</h1>
        <p class="sub">Ringkasan hewan peliharaanmu hari ini.</p>
    </div>
    <a href="{{ route('hewan.create') }}" class="btn">Tambah hewan</a>
</div>

<div class="stats">
    <div class="stat"><span>Total hewan</span><b>{{ $total }}</b></div>
    <div class="stat soon"><span>Jadwal 7 hari ke depan</span><b>{{ $segera }}</b></div>
    <div class="stat late"><span>Jadwal terlambat</span><b>{{ $terlambat }}</b></div>
    <div class="stat"><span>Biaya perawatan bulan ini</span><b style="font-size:24px;padding-top:6px">Rp {{ number_format($biayaBulanIni, 0, ',', '.') }}</b></div>
</div>

<div class="head">
    <h2 style="font-size:20px">Jadwal terdekat</h2>
    <a href="{{ route('pengingat') }}">Lihat semua</a>
</div>
@forelse ($jadwalTerdekat as $item)
    @include('pengingat._baris', ['item' => $item])
@empty
    <div class="empty" style="margin-bottom:10px">Belum ada jadwal vaksin atau kontrol.</div>
@endforelse

<div class="head" style="margin-top:28px">
    <h2 style="font-size:20px">Terakhir ditambahkan</h2>
    <a href="{{ route('hewan.index') }}">Lihat semua hewan</a>
</div>
@if ($terbaru->isEmpty())
    <div class="empty">
        <p style="margin-bottom:12px">Belum ada hewan yang tercatat.</p>
        <a href="{{ route('hewan.create') }}" class="btn">Tambah hewan pertama</a>
    </div>
@else
    <div class="grid">
        @foreach ($terbaru as $hewan)
            @include('hewan._kartu', ['hewan' => $hewan])
        @endforeach
    </div>
@endif
@endsection
