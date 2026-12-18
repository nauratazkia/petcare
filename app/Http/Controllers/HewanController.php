<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HewanController extends Controller
{
    public const JENIS = ['Kucing', 'Anjing', 'Kelinci', 'Burung', 'Hamster', 'Ikan', 'Lainnya'];

    private function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'in:' . implode(',', self::JENIS)],
            'ras' => ['nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:jantan,betina'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'berat' => ['nullable', 'numeric', 'min:0', 'max:999'],
            'vaksin_berikutnya' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ];
    }

    private function pastikanMilikSendiri(Request $request, Hewan $hewan): void
    {
        abort_if($hewan->user_id !== $request->user()->id, 403);
    }

    // READ: daftar + pencarian + filter jenis
    public function index(Request $request)
    {
        $hewans = Hewan::milik($request->user()->id)
            ->when($request->q, fn ($q, $kata) => $q->where('nama', 'like', "%{$kata}%"))
            ->when($request->jenis, fn ($q, $jenis) => $q->where('jenis', $jenis))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $daftarJenis = self::JENIS;

        return view('hewan.index', compact('hewans', 'daftarJenis'));
    }

    // CREATE (form)
    public function create()
    {
        $daftarJenis = self::JENIS;

        return view('hewan.create', compact('daftarJenis'));
    }

    // CREATE (simpan)
    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('hewan', 'public');
        }

        $data['user_id'] = $request->user()->id;
        $hewan = Hewan::create($data);

        return redirect()->route('hewan.show', $hewan)->with('success', 'Hewan berhasil ditambahkan. Sekarang kamu bisa mencatat riwayat kesehatannya.');
    }

    // READ (detail + riwayat kesehatan)
    public function show(Request $request, Hewan $hewan)
    {
        $this->pastikanMilikSendiri($request, $hewan);

        $riwayats = $hewan->riwayats()->orderByDesc('tanggal')->get();
        $totalBiaya = $riwayats->sum('biaya');

        return view('hewan.show', compact('hewan', 'riwayats', 'totalBiaya'));
    }

    // UPDATE (form)
    public function edit(Request $request, Hewan $hewan)
    {
        $this->pastikanMilikSendiri($request, $hewan);
        $daftarJenis = self::JENIS;

        return view('hewan.edit', compact('hewan', 'daftarJenis'));
    }

    // UPDATE (simpan)
    public function update(Request $request, Hewan $hewan)
    {
        $this->pastikanMilikSendiri($request, $hewan);
        $data = $request->validate($this->aturan());

        if ($request->hasFile('foto')) {
            if ($hewan->foto) {
                Storage::disk('public')->delete($hewan->foto);
            }
            $data['foto'] = $request->file('foto')->store('hewan', 'public');
        } else {
            unset($data['foto']);
        }

        $hewan->update($data);

        return redirect()->route('hewan.show', $hewan)->with('success', 'Data hewan berhasil diperbarui.');
    }

    // DELETE
    public function destroy(Request $request, Hewan $hewan)
    {
        $this->pastikanMilikSendiri($request, $hewan);

        if ($hewan->foto) {
            Storage::disk('public')->delete($hewan->foto);
        }
        $hewan->delete();

        return redirect()->route('hewan.index')->with('success', 'Data hewan berhasil dihapus.');
    }
}
