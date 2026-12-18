<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Riwayat;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $pengingat = PengingatController::ambil($userId);

        $total = Hewan::milik($userId)->count();
        $terlambat = $pengingat->where('status', 'terlambat')->count();
        $segera = $pengingat->where('status', 'segera')->count();
        $biayaBulanIni = Riwayat::whereHas('hewan', fn ($q) => $q->where('user_id', $userId))
            ->whereBetween('tanggal', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('biaya');

        $jadwalTerdekat = $pengingat->take(4);
        $terbaru = Hewan::milik($userId)->latest()->take(3)->get();

        return view('dashboard', compact('total', 'terlambat', 'segera', 'biayaBulanIni', 'jadwalTerdekat', 'terbaru'));
    }
}
