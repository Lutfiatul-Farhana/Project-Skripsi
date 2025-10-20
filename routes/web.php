<?php

use App\Http\Controllers\JurusanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\JadmapelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TahunAjaranController;


   // Route::get('/', function () {
      //  return view('welcome');
    //});

Route::get('', [LoginController::class, 'index'])->name('login');
Route::post('', [LoginController::class, 'login']);

Route::middleware('auth')->group(function () {
Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin/akademik', [AdminController::class, 'akademik']);
Route::get('/admin/guru', [AdminController::class, 'guru'])->middleware('auth:guru');
Route::get('/admin/kepala_sekolah', [AdminController::class, 'kepala_sekolah']);
});


//guru
Route::middleware(['auth:web,guru'])->group(function () {
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/guru/export/pdf', [DashboardController::class, 'exportPdf'])->name('dashboardguru.export.pdf');
Route::get('/guru/export/word', [DashboardController::class, 'exportWord'])->name('dashboardguru.export.word');
Route::PUT('/guru/{id}',[GuruController::class, 'update'])->name('guru.update');
Route::get('/guru/{id}/edit',[GuruController::class, 'edit'])->name('guru.edit');
});

Route::middleware(['auth:guru'])->group(function () {
Route::get('/guru/profil', [GuruController::class, 'profil'])->name('guru.profil');
Route::get('/guru/kelas', [GuruController::class, 'kelasSaya'])->name('guru.kelas');
Route::get('/guru/kelas/{id}', [GuruController::class, 'siswaSaya'])->name('guru.siswa');


});

Route::middleware('auth')->group(function () {

Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
Route::get('/guru/create', [GuruController::class, 'create'])->name('guru.create');
Route::post('/guru/store',[GuruController::class, 'store'])->name('guru.store');
Route::delete('/guru/{id}',[GuruController::class, 'destroy'])->name('guru.destroy');


// tahun ajaran
Route::get('/tahunajaran', [TahunAjaranController::class, 'index'])->name('tahunajaran.index');
Route::get('/tahunajaran/create', [TahunAjaranController::class, 'create'])->name('tahunajaran.create');
Route::post('/tahunajaran/store',[TahunAjaranController::class, 'store'])->name('tahunajaran.store');
Route::PUT('/tahunajaran/{id}',[TahunAjaranController::class, 'update'])->name('tahunajaran.update');
Route::get('/tahunajaran/{id}/edit',[TahunAjaranController::class, 'edit'])->name('tahunajaran.edit');
Route::delete('/tahunajaran/{id}',[TahunAjaranController::class, 'destroy'])->name('tahunajaran.destroy');

//kelas
Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
Route::get('/kelas/create', [kelasController::class, 'create'])->name('kelas.create');
Route::post('/kelas/store',[KelasController::class, 'store'])->name('kelas.store');
Route::PUT('/kelas/{id}',[KelasController::class, 'update'])->name('kelas.update');
Route::get('/kelas/{id}/edit',[KelasController::class, 'edit'])->name('kelas.edit');
Route::delete('/kelas/{id}',[KelasController::class, 'destroy'])->name('kelas.destroy');

//siswa
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa/store',[SiswaController::class, 'store'])->name('siswa.store');
Route::PUT('/siswa/{id}',[SiswaController::class, 'update'])->name('siswa.update');
Route::get('/siswa/{id}/edit',[SiswaController::class, 'edit'])->name('siswa.edit');
Route::delete('/siswa/{id}',[SiswaController::class, 'destroy'])->name('siswa.destroy');


//jurusan
Route::get('/jurusan', [JurusanController::class, 'index'])->name('jurusan.index');
Route::get('/jurusan/create', [JurusanController::class, 'create'])->name('jurusan.create');
Route::post('/jurusan/store',[JurusanController::class, 'store'])->name('jurusan.store');
Route::PUT('/jurusan/{id}',[JurusanController::class, 'update'])->name('jurusan.update');
Route::get('/jurusan/{id}/edit',[JurusanController::class, 'edit'])->name('jurusan.edit');
Route::delete('/jurusan/{id}',[JurusanController::class, 'destroy'])->name('jurusan.destroy');


//mapel
Route::get('/mapel', [MapelController::class, 'index'])->name('mapel.index');
Route::get('/mapel/create', [MapelController::class, 'create'])->name('mapel.create');
Route::post('/mapel/store',[MapelController::class, 'store'])->name('mapel.store');
Route::PUT('/mapel/{id}',[MapelController::class, 'update'])->name('mapel.update');
Route::get('/mapel/{id}/edit',[MapelController::class, 'edit'])->name('mapel.edit');
Route::delete('/mapel/{id}',[MapelController::class, 'destroy'])->name('mapel.destroy');

//jadmapel
Route::get('/jadmapel', [JadmapelController::class, 'index'])->name('jadmapel.index');
Route::get('/jadmapel/create', [JadmapelController::class, 'create'])->name('jadmapel.create');
Route::post('/jadmapel/store',[JadmapelController::class, 'store'])->name('jadmapel.store');
Route::PUT('/jadmapel/{id}',[JadmapelController::class, 'update'])->name('jadmapel.update');
Route::get('/jadmapel/{id}/edit',[JadmapelController::class, 'edit'])->name('jadmapel.edit');
Route::delete('/jadmapel/{id}',[JadmapelController::class, 'destroy'])->name('jadmapel.destroy');
Route::get('/jadmapel/export/pdf', [JadmapelController::class, 'exportPdf'])->name('jadmapel.export.pdf');
Route::get('/jadmapel/export/word', [JadmapelController::class, 'exportWord'])->name('jadmapel.export.word');
});


Route::get('/logout', [LoginController::class, 'logout'])->name('logout');