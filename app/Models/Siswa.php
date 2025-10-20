<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas'; //nama tabelnya
    protected $fillable = ['nis', 'nama', 'jenis_kelamin', 'kelas_id', 'alamat', 'no_tlp'];

     // Relasi ke tabel kelas
     public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
