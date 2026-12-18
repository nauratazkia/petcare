@php $h = $hewan ?? null; @endphp

<div class="field">
    <label for="nama">Nama hewan</label>
    <input id="nama" type="text" name="nama" value="{{ old('nama', $h?->nama) }}" required>
</div>

<div class="two">
    <div class="field">
        <label for="jenis">Jenis</label>
        <select id="jenis" name="jenis" required>
            <option value="">Pilih jenis</option>
            @foreach ($daftarJenis as $jenis)
                <option value="{{ $jenis }}" @selected(old('jenis', $h?->jenis) === $jenis)>{{ $jenis }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="ras">Ras</label>
        <input id="ras" type="text" name="ras" value="{{ old('ras', $h?->ras) }}" placeholder="Contoh: Persia">
    </div>
</div>

<div class="two">
    <div class="field">
        <label for="jenis_kelamin">Jenis kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin" required>
            <option value="jantan" @selected(old('jenis_kelamin', $h?->jenis_kelamin) === 'jantan')>Jantan</option>
            <option value="betina" @selected(old('jenis_kelamin', $h?->jenis_kelamin) === 'betina')>Betina</option>
        </select>
    </div>
    <div class="field">
        <label for="berat">Berat (kg)</label>
        <input id="berat" type="number" step="0.01" min="0" name="berat" value="{{ old('berat', $h?->berat) }}">
    </div>
</div>

<div class="two">
    <div class="field">
        <label for="tanggal_lahir">Tanggal lahir</label>
        <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $h?->tanggal_lahir?->format('Y-m-d')) }}">
    </div>
    <div class="field">
        <label for="vaksin_berikutnya">Jadwal vaksin berikutnya</label>
        <input id="vaksin_berikutnya" type="date" name="vaksin_berikutnya" value="{{ old('vaksin_berikutnya', $h?->vaksin_berikutnya?->format('Y-m-d')) }}">
    </div>
</div>

<div class="field">
    <label for="foto">Foto</label>
    <input id="foto" type="file" name="foto" accept="image/*">
    <small>Opsional. JPG atau PNG, maksimal 2 MB.{{ $h?->foto ? ' Kosongkan jika tidak ingin mengganti foto.' : '' }}</small>
</div>

<div class="field">
    <label for="catatan">Catatan</label>
    <textarea id="catatan" name="catatan" rows="3" placeholder="Makanan favorit, alergi, kebiasaan">{{ old('catatan', $h?->catatan) }}</textarea>
</div>
