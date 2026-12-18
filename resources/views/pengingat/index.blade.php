@extends('layouts.app')
@section('title', 'Pengingat')
@section('content')
<div class="head">
    <div>
        <h1>Pengingat</h1>
        <p class="sub">Semua jadwal vaksin dan kontrol, diurutkan dari yang paling dekat.</p>
    </div>
</div>

@if ($kosong)
    <div class="empty">
        <p style="margin-bottom:12px">Belum ada jadwal. Isi jadwal vaksin di data hewan atau tanggal kontrol di riwayat kesehatan.</p>
        <a href="{{ route('hewan.index') }}" class="btn">Buka daftar hewan</a>
    </div>
@else
    @if ($terlambat->isNotEmpty())
        <h2 class="section-title" style="color:var(--late)">Terlambat</h2>
        @foreach ($terlambat as $item) @include('pengingat._baris', ['item' => $item]) @endforeach
    @endif

    @if ($segera->isNotEmpty())
        <h2 class="section-title" style="color:var(--soon)">7 hari ke depan</h2>
        @foreach ($segera as $item) @include('pengingat._baris', ['item' => $item]) @endforeach
    @endif

    @if ($nanti->isNotEmpty())
        <h2 class="section-title">Nanti</h2>
        @foreach ($nanti as $item) @include('pengingat._baris', ['item' => $item]) @endforeach
    @endif
@endif
@endsection
