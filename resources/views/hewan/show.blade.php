@extends('layouts.app')
@section('title', $hewan->nama)
@section('content')
<a href="{{ route('hewan.index') }}" class="back">&larr; Kembali ke daftar</a>

<div class="head">
    <h1>{{ $hewan->nama }}</h1>
    <a href="{{ route('hewan.edit', $hewan) }}" class="btn ghost">Ubah data</a>
</div>

<div class="cols">
    <aside class="panel full">
        <div class="pet-top">
            <div class="ava" style="width:84px;height:84px;font-size:34px">
                @if ($hewan->foto)
                    <img src="{{ asset('storage/' . $hewan->foto) }}" alt="Foto {{ $hewan->nama }}">
                @else
                    {{ strtoupper(substr($hewan->nama, 0, 1)) }}
                @endif
            </div>
            <div>
                <p class="meta">{{ $hewan->jenis }}{{ $hewan->ras ? ', ' . $hewan->ras : '' }}</p>
                @switch($hewan->status_vaksin)
                    @case('terlambat') <span class="tag terlambat">Vaksin terlambat</span> @break
                    @case('segera') <span class="tag segera">Vaksin segera</span> @break
                    @case('aman') <span class="tag aman">Vaksin terjadwal</span> @break
                @endswitch
            </div>
        </div>

        <dl class="detail">
            <dt>Jenis kelamin</dt><dd>{{ ucfirst($hewan->jenis_kelamin) }}</dd>
            <dt>Tanggal lahir</dt><dd>{{ $hewan->tanggal_lahir ? $hewan->tanggal_lahir->translatedFormat('d M Y') . ' (' . $hewan->umur . ')' : 'Belum diisi' }}</dd>
            <dt>Berat</dt><dd>{{ $hewan->berat ? $hewan->berat . ' kg' : 'Belum diisi' }}</dd>
            <dt>Vaksin berikutnya</dt><dd>{{ $hewan->vaksin_berikutnya ? $hewan->vaksin_berikutnya->translatedFormat('d M Y') : 'Belum diisi' }}</dd>
            <dt>Catatan</dt><dd>{{ $hewan->catatan ?? 'Tidak ada catatan.' }}</dd>
        </dl>
    </aside>

    <section class="panel full">
        <div class="head" style="margin-bottom:6px">
            <div>
                <h2 style="font-size:20px">Riwayat kesehatan</h2>
                <p class="meta">{{ $riwayats->count() }} catatan, total biaya Rp {{ number_format($totalBiaya, 0, ',', '.') }}</p>
            </div>
            <a href="{{ route('hewan.riwayat.create', $hewan) }}" class="btn sm">Catat riwayat</a>
        </div>

        @forelse ($riwayats as $r)
            <div class="log">
                <div class="log-top">
                    <div>
                        <span class="tag info">{{ $r->label_jenis }}</span>
                        <b style="margin-left:6px">{{ $r->tanggal->translatedFormat('d M Y') }}</b>
                    </div>
                    <div class="actions" style="margin:0">
                        <a href="{{ route('riwayat.edit', $r) }}" class="btn ghost sm">Ubah</a>
                        <form action="{{ route('riwayat.destroy', $r) }}" method="POST" class="inline" onsubmit="return confirm('Hapus catatan riwayat ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn danger sm">Hapus</button>
                        </form>
                    </div>
                </div>
                <p class="meta">
                    {{ $r->klinik ?? 'Klinik tidak dicatat' }}
                    @if ($r->biaya) &middot; Rp {{ number_format($r->biaya, 0, ',', '.') }} @endif
                    @if ($r->tanggal_berikutnya) &middot; Berikutnya {{ $r->tanggal_berikutnya->translatedFormat('d M Y') }} @endif
                </p>
                @if ($r->catatan)
                    <p>{{ $r->catatan }}</p>
                @endif
            </div>
        @empty
            <div class="empty" style="margin-top:12px">
                <p style="margin-bottom:12px">Belum ada riwayat kesehatan untuk {{ $hewan->nama }}.</p>
                <a href="{{ route('hewan.riwayat.create', $hewan) }}" class="btn">Catat riwayat pertama</a>
            </div>
        @endforelse
    </section>
</div>
@endsection
