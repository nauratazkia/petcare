<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Riwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class PengingatController extends Controller
{
    public static function status(Carbon $tanggal): string
    {
        if ($tanggal->lt(today())) {
            return 'terlambat';
        }

        return $tanggal->lte(today()->addDays(7)) ? 'segera' : 'aman';
    }

    // Gabungan jadwal vaksin hewan + jadwal kontrol dari riwayat, urut tanggal
    public static function ambil(int $userId): Collection
    {
        $item = collect();

        Hewan::milik($userId)->whereNotNull('vaksin_berikutnya')->get()->each(function ($h) use ($item) {
            $item->push(['tanggal' => $h->vaksin_berikutnya, 'hewan' => $h, 'judul' => 'Vaksin berikutnya']);
        });

        Riwayat::with('hewan')
            ->whereHas('hewan', fn ($q) => $q->where('user_id', $userId))
            ->where('jenis', '!=', 'vaksin')
            ->whereDate('tanggal_berikutnya', '>=', today())
            ->get()
            ->each(function ($r) use ($item) {
                $item->push(['tanggal' => $r->tanggal_berikutnya, 'hewan' => $r->hewan, 'judul' => 'Kontrol: ' . $r->label_jenis]);
            });

        return $item->sortBy('tanggal')->values()->map(function ($i) {
            $i['status'] = self::status($i['tanggal']);

            return $i;
        });
    }

    public function index(Request $request)
    {
        $semua = self::ambil($request->user()->id);

        return view('pengingat.index', [
            'terlambat' => $semua->where('status', 'terlambat'),
            'segera' => $semua->where('status', 'segera'),
            'nanti' => $semua->where('status', 'aman'),
            'kosong' => $semua->isEmpty(),
        ]);
    }
}
