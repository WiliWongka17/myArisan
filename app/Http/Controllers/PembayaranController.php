<?php

namespace App\Http\Controllers;

use App\Models\Arisan;
use App\Models\Pembayaran;
use App\Models\Peserta;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pembayaran::with(['arisan', 'peserta'])->latest();

        // Optional filtering by Arisan
        if ($request->filled('arisan_id')) {
            $query->where('arisan_id', $request->arisan_id);
        }

        $pembayarans = $query->get();
        $arisans = Arisan::all();

        return view('pembayaran.index', compact('pembayarans', 'arisans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Load active arisans with their registered participants
        $arisans = Arisan::with('pesertas')->where('status', 'aktif')->get();
        
        return view('pembayaran.create', compact('arisans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'arisan_id' => 'required|exists:arisans,id',
            'peserta_id' => 'required|exists:pesertas,id',
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:0',
            'status_pembayaran' => 'required|string|in:lunas,belum_lunas',
        ]);

        Pembayaran::create($validated);

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dicatat!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Catatan pembayaran berhasil dihapus!');
    }
}
