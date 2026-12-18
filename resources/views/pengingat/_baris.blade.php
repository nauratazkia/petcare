<div class="row">
    <div class="when">{{ $item['tanggal']->translatedFormat('d M') }}<small>{{ $item['tanggal']->format('Y') }}</small></div>
    <div class="grow">
        <b>{{ $item['hewan']->nama }}</b>
        <div class="meta">{{ $item['judul'] }}</div>
    </div>
    @switch($item['status'])
        @case('terlambat') <span class="tag terlambat">Terlambat</span> @break
        @case('segera') <span class="tag segera">{{ $item['tanggal']->isToday() ? 'Hari ini' : 'Segera' }}</span> @break
        @default <span class="tag aman">Terjadwal</span>
    @endswitch
    <a href="{{ route('hewan.show', $item['hewan']) }}" class="btn ghost sm">Buka</a>
</div>
