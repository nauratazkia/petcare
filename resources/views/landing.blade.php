@extends('layouts.app')
@section('title', 'Catatan kesehatan hewan peliharaan')
@section('content')
<section class="hero">
    <div>
        <h1>Kesehatan hewan peliharaanmu, rapi di satu tempat.</h1>
        <p class="lead">Catat profil, riwayat vaksin, periksa dokter, dan biaya perawatan. PetCare mengingatkan jadwal berikutnya supaya tidak terlewat.</p>
        <div class="cta">
            <a href="{{ route('register') }}" class="btn lg">Daftar gratis</a>
            <a href="{{ route('login') }}" class="btn ghost lg">Masuk</a>
        </div>
    </div>
    <div class="tagcard" aria-hidden="true">
        <div class="hole"></div>
        <div class="pet-top" style="margin-bottom:12px">
            <div class="ava">M</div>
            <div><h3>Mochi</h3><p class="meta">Kucing, Persia, 2 tahun</p></div>
        </div>
        <p style="margin-bottom:8px"><span class="tag segera">Vaksin segera, 22 Des</span></p>
        <p class="meta">Periksa terakhir: Klinik Hewan Sehat<br>Total biaya tahun ini: Rp 425.000</p>
    </div>
</section>

<section class="feats">
    <div class="feat">
        <h3>Profil lengkap</h3>
        <p class="meta">Nama, jenis, ras, umur, berat, dan foto setiap hewan.</p>
    </div>
    <div class="feat">
        <h3>Riwayat kesehatan</h3>
        <p class="meta">Vaksin, periksa dokter, obat, dan grooming, lengkap dengan klinik dan biaya.</p>
    </div>
    <div class="feat">
        <h3>Pengingat jadwal</h3>
        <p class="meta">Lihat vaksin dan kontrol yang terlambat atau segera tiba dalam satu halaman.</p>
    </div>
</section>
@endsection
