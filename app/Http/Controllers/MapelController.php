<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use App\Models\Jurusan;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index(Request $request)
{
    $jurusans = Jurusan::all();

    $mapels = Mapel::with('jurusan');

    if ($request->filled('jurusan_id')) {
        $mapels->where('jurusan_id', $request->jurusan_id);
    }

    $mapels = $mapels->paginate(4)->appends($request->query()); // Pagination 7 per halaman

    return view('mapel.index', compact('mapels', 'jurusans'));
}

    public function create()
    {
        $jurusans = Jurusan::all(); // Ambil semua jurusan
        $tahunAjarans = TahunAjaran::all(); // Ambil semua tahun ajaran
        return view('mapel.create', compact('jurusans', 'tahunAjarans'));
    }

    public function getMapelsByJurusan($jurusanId)
    {
        // Ambil mapel yang terkait dengan jurusan yang dipilih
        $jurusan = Jurusan::with('mapels')->find($jurusanId);
        return response()->json([
            'mapels' => $jurusan->mapels,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required', // Nama mapel harus diisi
            'jurusan_id' => 'required|exists:jurusans,id', // Pastikan jurusan_id ada di tabel jurusans
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id', // Pastikan tahun_ajaran_id ada di tabel tahun_ajarans
        ]);

         // mengecek apakah kombinasi nama + jurusan sudah ada
    $exists = Mapel::where('nama', $request->nama)
    ->where('jurusan_id', $request->jurusan_id)
    ->exists();

if ($exists) {
return back()->withErrors(['nama' => 'Nama Mapel dengan jurusan tersebut sudah ada.'])->withInput();
}
    
        // Simpan mapel baru
        Mapel::create([
            'nama' => $request->nama,
            'jurusan_id' => $request->jurusan_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
        ]);
    
        return redirect()->route('mapel.index')->with('success', 'Data berhasil ditambahkan!');
    
    }
    public function edit($id)
    {
        $mapel = Mapel::findOrFail($id);
        $jurusans = Jurusan::all();
        $tahunAjarans = TahunAjaran::all();
        return view('mapel.edit', compact('mapel', 'jurusans', 'tahunAjarans'));
    }

    public function update(Request $request, $id)
    {
        $mapel = Mapel::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'jurusan_id' => 'required|exists:jurusans,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
        ]);

        $exists = Mapel::where('nama', $request->nama)
        ->where('jurusan_id', $request->jurusan_id)
        ->where('id', '!=', $id)
        ->exists();

if ($exists) {
return back()->withErrors(['nama' => 'Nama Mapel dengan jurusan tersebut sudah ada.'])->withInput();
}

        $mapel->update([
            'nama' => $request->nama,
            'jurusan_id' => $request->jurusan_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
        ]);

        return redirect()->route('mapel.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $mapel = Mapel::findOrFail($id);
        $mapel->delete();

        return redirect()->route('mapel.index')->with('success', 'Data berhasil dihapus!');
    }
}