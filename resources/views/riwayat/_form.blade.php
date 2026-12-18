@php $r = $riwayat ?? null; @endphp

<div class="two">
    <div class="field">
        <label for="jenis">Jenis</label>
        <select id="jenis" name="jenis" required>
            @foreach ($jenisRiwayat as $kode => $label)
                <option value="{{ $kode }}" @selected(old('jenis', $r?->jenis) === $kode)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="tanggal">Tanggal</label>
        <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', $r?->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
    </div>
</div>

<div class="two">
    <div class="field">
        <label for="klinik">Klinik / dokter</label>
        <input id="klinik" type="text" name="klinik" value="{{ old('klinik', $r?->klinik) }}" placeholder="Contoh: Klinik Hewan Sehat">
    </div>
    <div class="field">
        <label for="biaya">Biaya (Rp)</label>
        <input id="biaya" type="number" min="0" step="1000" name="biaya" value="{{ old('biaya', $r?->biaya) }}">
    </div>
</div>

<div class="field">
    <label for="tanggal_berikutnya">Jadwal berikutnya</label>
    <input id="tanggal_berikutnya" type="date" name="tanggal_berikutnya" value="{{ old('tanggal_berikutnya', $r?->tanggal_berikutnya?->format('Y-m-d')) }}">
    <small>Opsional. Untuk vaksin, jadwal vaksin hewan ikut diperbarui. Untuk jenis lain, muncul di halaman Pengingat.</small>
</div>

<div class="field">
    <label for="catatan">Catatan</label>
    <textarea id="catatan" name="catatan" rows="3" placeholder="Diagnosis, obat yang diberikan, anjuran dokter">{{ old('catatan', $r?->catatan) }}</textarea>
</div>
