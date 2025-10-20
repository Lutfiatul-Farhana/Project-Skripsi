<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Auth;


class SiswaController extends Controller
{
    

    public function index(Request $request)
    {
        $kelasId = $request->get('kelas_id');
        $kelas = Kelas::all();

    $kelasId ? $siswa = Siswa::with('kelas')->where('kelas_id', $kelasId)->paginate(10) : $siswa = Siswa::with('kelas')->paginate(4);
    
        return view('siswa.index', compact('kelas', 'siswa'));
    }
    
 public function create()
    {
        $kelas = Kelas::all();
        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $validasi = $request->validate([
            'nis' => 'required|unique:siswas,nis',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
            'alamat' => 'required',
            'no_tlp' => 'nullable|digits_between:10,13',
        ], [
            'nis.unique' => 'NIS sudah terdaftar, gunakan NIS lain.',
        ]);

        Siswa::create($validasi);

        return redirect()->route('siswa.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::all();
        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $validasi = $request->validate([
            'nis' => 'required|unique:siswas,nis,'.$id.',id',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
            'alamat' => 'required',
            'no_tlp' => 'nullable|digits_between:10,13',
        ], [
            'nis.unique' => 'NIS ini milik siswa lain.',
        ]);

        $siswa->update($validasi);

        return redirect()->route('siswa.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data berhasil dihapus!');
    }
}