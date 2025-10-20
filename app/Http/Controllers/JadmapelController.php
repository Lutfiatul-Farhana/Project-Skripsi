<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Jadmapel;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Validation\Rule;
use PhpOffice\PhpWord\IOFactory;
use Illuminate\Support\Facades\Auth;


class JadmapelController extends Controller
{
    public function index(Request $request)
{
    // mengambil data user yang login
    $user = Auth::user(); 

    $tahunAjaranId = $request->tahun_ajaran_id;
    $kelasId = $request->kelas_id;

    // Ambil semua tahun ajaran untuk dropdown pertama
    $tahunAjarans = TahunAjaran::all();

    $kelasList = Kelas::query()
        ->when($tahunAjaranId, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranId))
        ->get();

       
    // Siapkan variabel jadmapel kosong
    $jadmapels = collect();

    // Logika berdasarkan role
    if ($user->role === 'akademik') {
        // Admin bisa langsung lihat semua jadwal jika tidak menggunakan filter
        $jadmapels = Jadmapel::when($tahunAjaranId, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranId))
            ->when($kelasId, fn($q) => $q->where('kelas_id', $kelasId))
            ->paginate(4);
    } elseif ($user->role === 'kepala_sekolah') {
        // Kepsek hanya melihat data setelah filter dipilih
        if ($tahunAjaranId && $kelasId) {
            $jadmapels = Jadmapel::where('tahun_ajaran_id', $tahunAjaranId)
                ->where('kelas_id', $kelasId)
                ->paginate(4);
        } elseif ($tahunAjaranId && !$kelasId) {
            // Jika hanya tahun ajaran yang dipilih, tampilkan semua jadwal di tahun ajaran tersebut
            $jadmapels = Jadmapel::where('tahun_ajaran_id', $tahunAjaranId)->paginate(4);
        }
    }

    return view('jadmapel.index', compact('kelasList', 'tahunAjarans', 'jadmapels', 'kelasId', 'tahunAjaranId'));
}

    public function create() {
        $mapels = Mapel::all();
        $gurus = Guru::all();
        $kelas = Kelas::all();
        $tahunAjarans = TahunAjaran::all();

        return view('jadmapel.create', compact('mapels', 'gurus', 'kelas', 'tahunAjarans'));
    }

    public function exportPdf(Request $request)
    {
        $kelasId = $request->kelas_id;
        $tahunAjaranId = $request->tahun_ajaran_id;
    
        // Ambil data jadwal dengan filter kelas dan tahun ajaran
        $jadmapels = Jadmapel::with(['kelas', 'guru', 'mapel', 'tahunAjaran'])
            ->when($kelasId, fn($query) => $query->where('kelas_id', $kelasId))
            ->when($tahunAjaranId, fn($query) => $query->where('tahun_ajaran_id', $tahunAjaranId))
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();
    
        // Ambil informasi kelas dan tahun ajaran
        $kelas = Kelas::find($kelasId);
        $tahunAjaran = TahunAjaran::find($tahunAjaranId);
    
        $kelasNama = $kelas ? $kelas->nama : 'Semua Kelas';
        $tahunAjaranNama = $tahunAjaran ? $tahunAjaran->tahun : 'Semua Tahun Ajaran';
        $semester = $tahunAjaran ? $tahunAjaran->semester : 'Semua Semester';
    
        // Generate PDF dari view
        $pdf = Pdf::loadView('jadmapel.export', compact('jadmapels', 'kelasNama', 'tahunAjaranNama', 'semester'));
        return $pdf->download('jadwal_pelajaran.pdf');
    }
    
    

public function exportWord(Request $request)
{
    // Ambil kelas dan tahun ajaran yang dipilih dari request
    $kelasId = $request->kelas_id;
    $tahunAjaranId = $request->tahun_ajaran_id;

    // Ambil jadmapel sesuai kelas dan tahun ajaran yang dipilih
    $jadmapels = Jadmapel::with(['kelas', 'guru', 'mapel', 'tahunAjaran'])
    ->when($kelasId, fn($query) => $query->where('kelas_id', $kelasId))
    ->when($tahunAjaranId, fn($query) => $query->where('tahun_ajaran_id', $tahunAjaranId))
    ->orderBy('hari')
    ->orderBy('jam_mulai')
    ->get();

    $kelas = Kelas::find($kelasId);
    $tahunAjaran = TahunAjaran::find($tahunAjaranId);

    $kelasNama = $kelas ? $kelas->nama : 'Semua';
    $tahunAjaranNama = $tahunAjaran ? $tahunAjaran->tahun : 'Semua';
    $semester = $tahunAjaran ? $tahunAjaran->semester : 'Semua';

    $phpWord = new PhpWord();
    $section = $phpWord->addSection();

    $section->addText('Jadwal Pelajaran', ['bold' => true, 'size' => 16], ['alignment' => 'center']);
    $section->addText('Madrasah Aliyah Al Hasaniyah', ['bold' => true, 'size' => 14], ['alignment' => 'center']);
    $section->addText("Kelas: {$kelasNama}", ['bold' => true, 'size' => 12], ['alignment' => 'center']);
    $section->addText("Tahun Ajaran: {$tahunAjaranNama}", ['bold' => true, 'size' => 12], ['alignment' => 'center']);
    $section->addText("Semester: {$semester}", ['bold' => true, 'size' => 12], ['alignment' => 'center']);
    $section->addTextBreak(1);
    
    $table = $section->addTable([
        'borderSize' => 6,
        'borderColor' => '000000',
        'cellMargin' => 80 // Menambahkan margin di dalam sel
    ]);

    // Menambahkan header tabel
    $table->addRow();
    $table->addCell(1000, ['align' => 'center', 'valign' => 'center'])->addText("No");
    $table->addCell(2000, ['align' => 'center', 'valign' => 'center'])->addText("Hari");
    $table->addCell(3000, ['align' => 'center', 'valign' => 'center'])->addText("Jam");
    $table->addCell(3000, ['align' => 'center', 'valign' => 'center'])->addText("Kelas");
    $table->addCell(3000, ['align' => 'center', 'valign' => 'center'])->addText("Guru");
    $table->addCell(3000, ['align' => 'center', 'valign' => 'center'])->addText("Mapel");

    // Menambahkan data ke dalam tabel
    foreach ($jadmapels as $i => $jadmapel) {
        $table->addRow();
        $table->addCell(1000, ['align' => 'center', 'valign' => 'center'])->addText($i + 1);
        $table->addCell(2000, ['align' => 'center', 'valign' => 'center'])->addText($jadmapel->hari);
        $table->addCell(3000, ['align' => 'center', 'valign' => 'center'])->addText($jadmapel->jam_mulai . ' - ' . $jadmapel->jam_selesai);
        $table->addCell(3000, ['align' => 'center', 'valign' => 'center'])->addText($jadmapel->kelas->nama);
        $table->addCell(3000, ['align' => 'center', 'valign' => 'center'])->addText($jadmapel->guru->nama);
        $table->addCell(3000, ['align' => 'center', 'valign' => 'center'])->addText($jadmapel->mapel->nama);
    }

    // Menyimpan file sementara dan mengunduhnya
    $filename = 'jadwal_pelajaran.docx';
    $tempFile = tempnam(sys_get_temp_dir(), $filename);
    $writer = IOFactory::createWriter($phpWord, 'Word2007');
    $writer->save($tempFile);

    return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
}


public function store(Request $request)
{
    // Validasi dasar
    $request->validate([
        'mapel_id' => 'required',
        'guru_id' => 'required',
        'kelas_id' => 'required',
        'hari' => 'required',
        'jam_mulai' => 'required|date_format:H:i',
        'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        'tahun_ajaran_id' => 'required',
    ], [
        'jam_selesai.after' => 'Jam selesai harus di atas jam mulai.',
    ]);

    // Cegah duplikasi persis sama (mapel, guru, kelas, hari, jam)
    $duplikat = Jadmapel::where('mapel_id', $request->mapel_id)
        ->where('guru_id', $request->guru_id)
        ->where('kelas_id', $request->kelas_id)
        ->where('hari', $request->hari)
        ->where('jam_mulai', $request->jam_mulai)
        ->where('jam_selesai', $request->jam_selesai)
        ->exists();

    if ($duplikat) {
        return redirect()->back()->withInput()->withErrors([
            'mapel_id' => 'Jadwal dengan kombinasi ini sudah ada.',
        ]);
    }

    // Cek bentrok guru di hari & jam yang sama walau beda mapel/kelas
    $bentrokGuru = Jadmapel::where('guru_id', $request->guru_id)
        ->where('hari', $request->hari)
        ->where(function ($query) use ($request) {
            $query->where('jam_mulai', '<', $request->jam_selesai)
                ->where('jam_selesai', '>', $request->jam_mulai);
        })
        ->exists();

    if ($bentrokGuru) {
        return redirect()->back()->withInput()->withErrors([
            'jam_mulai' => 'Guru sudah mengajar di waktu dan hari yang sama pada kelas lain',
        ]);
    }

    // Cek bentrok jadwal di kelas yang sama di jam & hari yang sama
    $bentrokKelas = Jadmapel::where('kelas_id', $request->kelas_id)
        ->where('hari', $request->hari)
        ->where(function ($query) use ($request) {
            $query->where('jam_mulai', '<', $request->jam_selesai)
                ->where('jam_selesai', '>', $request->jam_mulai);
        })
        ->exists();

    if ($bentrokKelas) {
        return redirect()->back()->withInput()->withErrors([
            'jam_mulai' => 'Kelas ini sudah memiliki jadwal lain di waktu dan hari yang sama.',
        ]);
    }

    // Lolos semua validasi, simpan
    Jadmapel::create($request->all());

    return redirect()->route('jadmapel.index')->with('success', 'Jadwal berhasil ditambahkan!');
}


        // Memperbarui data jadwal
        public function edit($id)
    {
        $jadmapel = Jadmapel::find($id);
        $kelas = Kelas::all();
        $gurus = Guru::all();
        $mapels = Mapel::all();
        $tahunAjarans = TahunAjaran::all();

       return view('jadmapel.edit', compact('jadmapel', 'kelas', 'gurus', 'mapels', 'tahunAjarans')); 
    }
    
    public function update(Request $request, $id)
{
    $request->validate([
        'mapel_id' => 'required',
        'guru_id' => 'required',
        'kelas_id' => 'required',
        'hari' => 'required',
        'jam_mulai' => 'required',
        'jam_selesai' => 'required|after:jam_mulai',
        'tahun_ajaran_id' => 'required',
    ], [
        'jam_selesai.after' => 'Jam selesai harus di atas jam mulai.',
    ]);

    // Cek duplikasi persis selain data yang sedang diedit
    $duplikat = Jadmapel::where('mapel_id', $request->mapel_id)
        ->where('guru_id', $request->guru_id)
        ->where('kelas_id', $request->kelas_id)
        ->where('hari', $request->hari)
        ->where('jam_mulai', $request->jam_mulai)
        ->where('jam_selesai', $request->jam_selesai)
        ->where('id', '!=', $id)
        ->exists();

    if ($duplikat) {
        return redirect()->back()->withInput()->withErrors([
            'mapel_id' => 'Jadwal dengan kombinasi ini sudah ada.',
        ]);
    }

    // Cek bentrok guru selain data ini
    $bentrokGuru = Jadmapel::where('guru_id', $request->guru_id)
        ->where('hari', $request->hari)
        ->where('id', '!=', $id)
        ->where(function ($query) use ($request) {
            $query->where('jam_mulai', '<', $request->jam_selesai)
                ->where('jam_selesai', '>', $request->jam_mulai);
        })
        ->exists();

    if ($bentrokGuru) {
        return redirect()->back()->withInput()->withErrors([
            'jam_mulai' => 'Guru sudah mengajar di waktu dan hari yang sama pada kelas lain.',
        ]);
    }

    // Cek bentrok kelas selain data ini
    $bentrokKelas = Jadmapel::where('kelas_id', $request->kelas_id)
        ->where('hari', $request->hari)
        ->where('id', '!=', $id)
        ->where(function ($query) use ($request) {
            $query->where('jam_mulai', '<', $request->jam_selesai)
                ->where('jam_selesai', '>', $request->jam_mulai);
        })
        ->exists();

    if ($bentrokKelas) {
        return redirect()->back()->withInput()->withErrors([
            'jam_mulai' => 'Kelas ini sudah memiliki jadwal lain di waktu dan hari yang sama.',
        ]);
    }

    // Lolos semua validasi, update data
    $jadmapel = Jadmapel::findOrFail($id);
    $jadmapel->update($request->all());

    return redirect()->route('jadmapel.index')->with('success', 'Jadwal berhasil diperbarui!');
}
    
    
        // Menghapus data jadwal
        public function destroy($id) 
        {
            $jadmapel = Jadmapel::findOrFail($id);
            $jadmapel->delete();
    
            return redirect()->route('jadmapel.index')->with('success', 'Jadwal berhasil dihapus!');
        }
    
}
