<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas'; //nama tabelnya
    protected $fillable = ['nama', 'guru_id', 'tahun_ajaran_id'];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

         // Relasi ke siswa dalam kelas ini
    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function jadmapels()
{
    return $this->hasMany(Jadmapel::class);
}
}
