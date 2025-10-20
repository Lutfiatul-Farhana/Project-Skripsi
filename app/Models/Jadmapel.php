<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadmapel extends Model
{
    use HasFactory;

    protected $fillable = ['mapel_id', 'guru_id', 'kelas_id', 'hari', 'jam_mulai', 'jam_selesai', 'tahun_ajaran_id'];

    // Relasi ke tabel Mapel
    public function mapel() {
        return $this->belongsTo(Mapel::class);
    }

    // Relasi ke tabel Guru
    public function guru() {
        return $this->belongsTo(Guru::class);
    }

    // Relasi ke tabel Kelas
    public function kelas() {
        return $this->belongsTo(Kelas::class);
    }

    public function tahunAjaran()
{
    return $this->belongsTo(TahunAjaran::class);
}
}
