<?php

namespace App\Http\Controllers;


use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Jadmapel;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\IOFactory;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {      
        // login admin dan kepala sekolah
    if (Auth::guard('web')->check()) {
        $jumlahGuru = Guru::count();
        $jumlahKelas = Kelas::count();
        $jumlahMapel = Mapel::count();
        $jumlahJadwal = Jadmapel::count();

        return view('dashboard', compact(
            'jumlahGuru', 'jumlahKelas', 'jumlahMapel', 'jumlahJadwal'
        ));
    }

    // login sebagai guru
    $guru = Auth::guard('guru')->user();

    $tahunAjaranId = $request->input('tahun_ajaran_id');
    $kelasId = $request->input('kelas_id');

    $tahunAjarans = TahunAjaran::all();

    $jadwalQuery = $guru->jadmapels()->with(['mapel', 'kelas'])->orderBy('hari')->orderBy('jam_mulai');

    if ($tahunAjaranId) {
        $kelasList = Kelas::where('tahun_ajaran_id', $tahunAjaranId)->get();

    } else {
        $kelasList = collect(); // kosongkan jika belum pilih tahun ajaran
    }

    // Ambil jadwal sesuai filter (misal)
    $jadwal = Jadmapel::with(['kelas', 'mapel'])
        ->when($tahunAjaranId, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranId))
        ->when($kelasId, fn($q) => $q->where('kelas_id', $kelasId))
        ->where('guru_id', Auth::guard('guru')->id())        
        ->get();

    // Hitung total jadwal guru tanpa filter kelas dan tahun ajaran (utk pesan awal)
    $totalJadwalGuru = Jadmapel::where('guru_id', Auth::guard('guru')->id())->count();

    return view('dashboardguru', compact(
        'tahunAjarans', 'kelasList', 'jadwal',
        'tahunAjaranId', 'kelasId', 'totalJadwalGuru'
    ));
    }
    

    public function exportPdf()
    {
        $guru = Auth::guard('guru')->user();

        $jadwal = $guru->jadmapels()
            ->with(['mapel', 'kelas'])
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $pdf = Pdf::loadView('guru.export', compact('guru', 'jadwal'));
        return $pdf->download('jadwal-guru.pdf');
    }

    public function exportWord()
{
    $guru = Auth::guard('guru')->user();

    $jadwal = $guru->jadmapels()
        ->with(['mapel', 'kelas'])
        ->orderBy('hari')
        ->orderBy('jam_mulai')
        ->get();

    $phpWord = new PhpWord();
    $section = $phpWord->addSection();

    // Judul
    $section->addText('Jadwal Pelajaran', ['bold' => true, 'size' => 16], ['alignment' => 'center']);
    $section->addText('Madrasah Aliyah Al Hasaniyah', ['bold' => true, 'size' => 14], ['alignment' => 'center']);
    $section->addText("Jadwal Pelajaran - {$guru->nama}", ['bold' => true, 'size' => 14]);

    // Tambahkan tabel
    $table = $section->addTable([
        'borderSize' => 6,
        'borderColor' => '000000',
        'cellMargin' => 50,
    ]);

    // Header tabel
    $table->addRow();
    $table->addCell(2000)->addText('Hari', ['bold' => true]);
    $table->addCell(2000)->addText('Jam', ['bold' => true]);
    $table->addCell(2000)->addText('Kelas', ['bold' => true]);
    $table->addCell(3000)->addText('Mata Pelajaran', ['bold' => true]);

    // Isi tabel
    foreach ($jadwal as $j) {
        $table->addRow();
        $table->addCell(2000)->addText($j->hari);
        $table->addCell(2000)->addText("{$j->jam_mulai} - {$j->jam_selesai}");
        $table->addCell(2000)->addText($j->kelas->nama);
        $table->addCell(3000)->addText($j->mapel->nama);
    }

    // Simpan dan download
    $fileName = 'jadwal-guru.docx';
    $tempFile = tempnam(sys_get_temp_dir(), $fileName);
    $writer = IOFactory::createWriter($phpWord, 'Word2007');
    $writer->save($tempFile);

    return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
}


    
}
