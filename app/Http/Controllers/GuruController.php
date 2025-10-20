<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jadmapel;
use Illuminate\Http\Request;
//use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function profil()
    {
        // Ambil data guru yang sedang login
        $guru = Auth::guard('guru')->user(); // Mengambil data guru yang sedang login

        // Kirim data guru ke tampilan
        return view('guru.profil', compact('guru'));
    }

    //data kelas yang di ajar
    public function kelasSaya()
{
    $guru = Auth::guard('guru')->user();

    // Mendapatkan kelas yang diajarkan oleh guru
    $kelas = Jadmapel::with('kelas')
        ->where('guru_id', $guru->id)
        ->get()
        ->pluck('kelas')
        ->unique('id');

    // Mengirimkan data kelas ke view
    return view('guru.kelas', compact('kelas'));
}

    // menampilkan siswa di kelas tertentu (dengan validasi apakah guru mengajar kelas tsb)
public function siswaSaya($id)
{
    $guru = Auth::guard('guru')->user();

    // Pastikan guru hanya bisa akses kelas yang diajarnya
    $kelas = Jadmapel::where('guru_id', $guru->id)
        ->where('kelas_id', $id)
        ->with('kelas.siswa')
        ->firstOrFail();

    return view('guru.siswa', [
        'siswa' => $kelas->kelas->siswa,
        'nama' => $kelas->kelas->nama,
    ]);
}

    //data mapel yang di ajar
    public function mapelSaya()
{
    $guru = Auth::guard('guru')->user();

    $mapel = Jadmapel::with('mapel')
        ->where('guru_id', $guru->id)
        ->get()
        ->pluck('mapel')
        ->unique('id');

    return view('guru.mapel', compact('mapel'));
}

    public function index()
    {
        $gurus = Guru::paginate(3); // menampilkan 3 data per halaman
        return view('guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('guru.create');
    }

    public function store(Request $request)
    {
        $validasi = $request->validate([
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'pendidikan' => 'required',
            'alamat' => 'required',
            'email' => [
                'required',
                'email',
                'regex: /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.com$/'
            ],         
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required',
            'no_tlp' => 'required||digits_between:10,13',
        ]);

        $validasi['password'] = Hash::make($request->password);
        $validasi['password_plain'] = $request->password;
        Guru::create($validasi);        
        
        return redirect()->route('guru.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $guru = Guru::find($id);
        return view('guru.edit', compact('guru')); 
    }

   public  function update(Request $request, $id)
   {
    $guru = Guru::find($id);
    $validasi = $request->validate([
        'nama' => 'required',
        'jenis_kelamin' => 'required',
        'pendidikan' => 'required',
        'alamat' => 'required',
        'email' => [
            'required',
            'email',
            'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.com$/'
        ],
        'password' => 'nullable|min:6|confirmed',
        'password_confirmation' => 'nullable',
        'no_tlp' => 'required||digits_between:10,13',
    ]);

    // Jika password diisi, baru hash dan simpan
    if ($request->filled('password')) {
        $validasi['password'] = Hash::make($request->password);
        $validasi['password_plain'] = $request->password;
    } else {
        // Jangan update password jika kosong
        unset($validasi['password']);
        unset($validasi['password_confirmation']);
    }

    $guru->update($validasi);    

// Cek role user yang sedang login (guru atau admin)
    if (Auth::guard('guru')->check()) {
        // Jika yang login adalah guru, arahkan ke profilnya
        return redirect()->route('guru.profil')->with('success', 'Data berhasil diperbarui!');

    } elseif (Auth::guard('web')->check() && Auth::user()->role == 'akademik') {
        // Jika yang login adalah admin (akademik), arahkan ke halaman index
        return redirect()->route('guru.index')->with('success', 'Data berhasil diperbarui!');
    }
    
   }

   public function destroy($id)
   {
    $guru = Guru::find($id);
    $guru->delete();

    return redirect()->route('guru.index')->with('success', 'Data berhasil dihapus!');
   }
}
