<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tahunAjarans = TahunAjaran::all();

        return view('tahunajaran.index', compact('tahunAjarans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tahunajaran.create',);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'tahun' => ['required'],
        'semester' => ['required'],
    ]);

    // Cek kombinasi tahun+semester sudah ada
    $exists = TahunAjaran::where('tahun', $request->tahun)
                         ->where('semester', $request->semester)
                         ->exists();

    if ($exists) {
        return back()->withErrors(['tahun' => 'Tahun ajaran dan semester ini sudah ada.'])
                     ->withInput();
    }

    TahunAjaran::create($request->only(['tahun', 'semester']));

    return redirect()->route('tahunajaran.index')->with('success', 'Data berhasil ditambahkan!');
}
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tahun = TahunAjaran::findOrFail($id);

        return view('tahunajaran.edit', compact('tahun'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tahun = TahunAjaran::findOrFail($id);
    
        $request->validate([
            'tahun' => ['required'],
            'semester' => ['required'],
        ]);
    
        // Cek kombinasi tahun+semester sudah ada, kecuali data ini sendiri (update)
        $exists = TahunAjaran::where('tahun', $request->tahun)
                             ->where('semester', $request->semester)
                             ->where('id', '!=', $id)
                             ->exists();
    
        if ($exists) {
            return back()->withErrors(['tahun' => 'Tahun ajaran dan semester ini sudah ada.'])
                         ->withInput();
        }
    
        $tahun->update($request->only(['tahun', 'semester']));
    
        return redirect()->route('tahunajaran.index')->with('success', 'Data berhasil diperbarui!');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tahun = TahunAjaran::findOrFail($id);
        $tahun->delete();
        return redirect()->route('tahunajaran.index')->with('success', 'Data berhasil dihapus!');
    }
}
