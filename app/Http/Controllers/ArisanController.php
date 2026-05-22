<?php

namespace App\Http\Controllers;

use App\Models\Arisan;
use App\Models\Peserta;
use Illuminate\Http\Request;

class ArisanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $arisans = Arisan::withCount(['pesertas', 'pembayarans'])->get();
        return view('arisan.index', compact('arisans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('arisan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_arisan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'nominal_iuran' => 'required|numeric|min:0',
            'tanggal_mulai' => 'required|date',
            'status' => 'required|string|in:aktif,selesai',
        ]);

        Arisan::create($validated);

        return redirect()->route('arisan.index')->with('success', 'Arisan berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Arisan $arisan)
    {
        $arisan->load(['pesertas', 'pembayarans.peserta']);
        
        // Get pesertas that are NOT in this arisan yet for the add member dropdown
        $currentPesertaIds = $arisan->pesertas->pluck('id');
        $availablePesertas = Peserta::whereNotIn('id', $currentPesertaIds)->get();

        return view('arisan.show', compact('arisan', 'availablePesertas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Arisan $arisan)
    {
        return view('arisan.edit', compact('arisan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Arisan $arisan)
    {
        $validated = $request->validate([
            'nama_arisan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'nominal_iuran' => 'required|numeric|min:0',
            'tanggal_mulai' => 'required|date',
            'status' => 'required|string|in:aktif,selesai',
        ]);

        $arisan->update($validated);

        return redirect()->route('arisan.index')->with('success', 'Arisan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Arisan $arisan)
    {
        $arisan->delete();

        return redirect()->route('arisan.index')->with('success', 'Arisan berhasil dihapus!');
    }

    /**
     * Add a participant to this arisan.
     */
    public function addPeserta(Request $request, Arisan $arisan)
    {
        $validated = $request->validate([
            'peserta_id' => 'required|exists:pesertas,id',
        ]);

        // Attach participant if not already attached
        if (!$arisan->pesertas()->where('peserta_id', $validated['peserta_id'])->exists()) {
            $arisan->pesertas()->attach($validated['peserta_id']);
        }

        return redirect()->route('arisan.show', $arisan->id)->with('success', 'Peserta berhasil ditambahkan ke Arisan!');
    }

    /**
     * Remove a participant from this arisan.
     */
    public function removePeserta(Arisan $arisan, Peserta $peserta)
    {
        $arisan->pesertas()->detach($peserta->id);

        return redirect()->route('arisan.show', $arisan->id)->with('success', 'Peserta berhasil dikeluarkan dari Arisan!');
    }
}
