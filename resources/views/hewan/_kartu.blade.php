<article class="pet">
    <div class="pet-top">
        <div class="ava">
            @if ($hewan->foto)
                <img src="{{ asset('storage/' . $hewan->foto) }}" alt="Foto {{ $hewan->nama }}">
            @else
                {{ strtoupper(substr($hewan->nama, 0, 1)) }}
            @endif
        </div>
        <div>
            <h3>{{ $hewan->nama }}</h3>
            <p class="meta">{{ $hewan->jenis }}{{ $hewan->ras ? ', ' . $hewan->ras : '' }}{{ $hewan->umur ? ', ' . $hewan->umur : '' }}</p>
        </div>
    </div>

    <div>
        @switch($hewan->status_vaksin)
            @case('terlambat') <span class="tag terlambat">Vaksin terlambat, {{ $hewan->vaksin_berikutnya->translatedFormat('d M Y') }}</span> @break
            @case('segera') <span class="tag segera">Vaksin segera, {{ $hewan->vaksin_berikutnya->translatedFormat('d M Y') }}</span> @break
            @case('aman') <span class="tag aman">Vaksin {{ $hewan->vaksin_berikutnya->translatedFormat('d M Y') }}</span> @break
            @default <span class="tag">Jadwal vaksin belum diisi</span>
        @endswitch
    </div>

    <div class="actions">
        <a href="{{ route('hewan.show', $hewan) }}" class="btn ghost sm">Detail</a>
        <a href="{{ route('hewan.edit', $hewan) }}" class="btn ghost sm">Ubah</a>
        <form action="{{ route('hewan.destroy', $hewan) }}" method="POST" onsubmit="return confirm('Hapus data {{ addslashes($hewan->nama) }} beserta seluruh riwayatnya?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn danger sm">Hapus</button>
        </form>
    </div>
</article>
