<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with(['guru', 'tahunajaran'])->paginate(5);
        return view('kelas.index', compact('kelas'));
    }

    public function create() {
        $gurus = Guru::all();
        $tahunAjarans = TahunAjaran::all();

        return view('kelas.create', compact('gurus', 'tahunAjarans'));
    }

    public function store(Request $request) {
       
        $request->validate([
            'nama' => 'required',
            'guru_id' => 'required',
            'tahun_ajaran_id' => 'required',
        ]);
    
        // mengecek apakah guru sudah menjadi wali kelas lain
        $guruMemegangKelas = Kelas::where('guru_id', $request->guru_id)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
            ->exists();
    
        if ($guruMemegangKelas) {
            return redirect()->back()->withInput()->withErrors([
                'guru_id' => 'Guru ini sudah menjadi wali kelas lain, tidak bisa memegang lebih dari satu kelas.',
            ]);
        }
    
        // mengecek apakah nama kelas sudah ada di tahun ajaran tersebut (agar tidak terjadi duplikasi kelas)
        $kelasDuplikat = Kelas::where('nama', $request->nama)
            ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
            ->exists();
    
        if ($kelasDuplikat) {
            return redirect()->back()->withInput()->withErrors([
                'nama' => 'Nama kelas ini sudah ada pada tahun ajaran yang sama.',
            ]);
        }
    
        // mennyimpan data
        Kelas::create([
            'nama' => $request->nama,
            'guru_id' => $request->guru_id,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
        ]);
    
        return redirect()->route('kelas.index')->with('success', 'Data berhasil ditambahkan!');
    }    

        // Memperbarui data jadwal
        public function edit($id)
    {
        $kelas = Kelas::find($id);
        $gurus = Guru::all();
        $tahunAjarans = TahunAjaran::all();


       return view('kelas.edit', compact('kelas', 'gurus',  'tahunAjarans')); 
    }
        
    public function update(Request $request, $id) 
{
    $request->validate([
        'nama' => 'required',
        'guru_id' => 'required',
        'tahun_ajaran_id' => 'required',
    ]);

    // mengecek jika guru sudah menjadi wali di kelas lain
    $guruMemegangKelas = Kelas::where('guru_id', $request->guru_id)
        ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
        ->where('id', '!=', $id)
        ->exists();

    if ($guruMemegangKelas) {
        return redirect()->back()->withInput()->withErrors([
            'guru_id' => 'Guru ini sudah menjadi wali kelas lain, tidak bisa memegang lebih dari satu kelas.',
        ]);
    }

    // mengecek  nama kelas sudah digunakan atau blm
    $kelasDuplikat = Kelas::where('nama', $request->nama)
        ->where('tahun_ajaran_id', $request->tahun_ajaran_id)
        ->where('id', '!=', $id)
        ->exists();

    if ($kelasDuplikat) {
        return redirect()->back()->withInput()->withErrors([
            'nama' => 'Nama kelas ini sudah ada pada tahun ajaran yang sama.',
        ]);
    }

    $kelas = Kelas::findOrFail($id);
    $kelas->update([
        'nama' => $request->nama,
        'guru_id' => $request->guru_id,
        'tahun_ajaran_id' => $request->tahun_ajaran_id,
    ]);

    return redirect()->route('kelas.index')->with('success', 'Data berhasil diperbarui!');
}

        // Menghapus data jadwal
        public function destroy($id) 
        {
            $k = Kelas::findOrFail($id);
            $k->delete();
    
            return redirect()->route('kelas.index')->with('success', 'Data berhasil dihapus!');
        }
}
