<?php

namespace App\Http\Controllers;

use App\Models\Arisan;
use App\Models\Peserta;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalArisan = Arisan::count();
        $totalPeserta = Peserta::count();
        $totalDanaKumpul = Pembayaran::sum('jumlah_bayar');

        $activeArisans = Arisan::where('status', 'aktif')->withCount('pesertas')->latest()->take(5)->get();
        $recentPembayarans = Pembayaran::with(['arisan', 'peserta'])->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalArisan',
            'totalPeserta',
            'totalDanaKumpul',
            'activeArisans',
            'recentPembayarans'
        ));
    }
}
