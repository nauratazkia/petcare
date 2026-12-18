<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Riwayat;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    private function aturan(): array
    {
        return [
            'jenis' => ['required', 'in:' . implode(',', array_keys(Riwayat::JENIS))],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'klinik' => ['nullable', 'string', 'max:100'],
            'biaya' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'catatan' => ['nullable', 'string'],
            'tanggal_berikutnya' => ['nullable', 'date', 'after:tanggal'],
        ];
    }

    private function pastikanMilikSendiri(Request $request, Hewan $hewan): void
    {
        abort_if($hewan->user_id !== $request->user()->id, 403);
    }

    // Jika riwayat bertipe vaksin punya jadwal berikutnya, jadwal vaksin hewan ikut diperbarui
    private function sinkronVaksin(Hewan $hewan, array $data): void
    {
        if ($data['jenis'] === 'vaksin' && ! empty($data['tanggal_berikutnya'])) {
            $hewan->update(['vaksin_berikutnya' => $data['tanggal_berikutnya']]);
        }
    }

    // CREATE (form)
    public function create(Request $request, Hewan $hewan)
    {
        $this->pastikanMilikSendiri($request, $hewan);
        $jenisRiwayat = Riwayat::JENIS;

        return view('riwayat.create', compact('hewan', 'jenisRiwayat'));
    }

    // CREATE (simpan)
    public function store(Request $request, Hewan $hewan)
    {
        $this->pastikanMilikSendiri($request, $hewan);
        $data = $request->validate($this->aturan());

        $hewan->riwayats()->create($data);
        $this->sinkronVaksin($hewan, $data);

        return redirect()->route('hewan.show', $hewan)->with('success', 'Riwayat kesehatan berhasil dicatat.');
    }

    // UPDATE (form)
    public function edit(Request $request, Riwayat $riwayat)
    {
        $hewan = $riwayat->hewan;
        $this->pastikanMilikSendiri($request, $hewan);
        $jenisRiwayat = Riwayat::JENIS;

        return view('riwayat.edit', compact('hewan', 'riwayat', 'jenisRiwayat'));
    }

    // UPDATE (simpan)
    public function update(Request $request, Riwayat $riwayat)
    {
        $hewan = $riwayat->hewan;
        $this->pastikanMilikSendiri($request, $hewan);
        $data = $request->validate($this->aturan());

        $riwayat->update($data);
        $this->sinkronVaksin($hewan, $data);

        return redirect()->route('hewan.show', $hewan)->with('success', 'Riwayat kesehatan berhasil diperbarui.');
    }

    // DELETE
    public function destroy(Request $request, Riwayat $riwayat)
    {
        $hewan = $riwayat->hewan;
        $this->pastikanMilikSendiri($request, $hewan);
        $riwayat->delete();

        return redirect()->route('hewan.show', $hewan)->with('success', 'Riwayat berhasil dihapus.');
    }
}
