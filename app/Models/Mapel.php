<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    protected $table = 'mapels';
    protected $fillable = ['nama', 'jurusan_id', 'tahun_ajaran_id'];

    public function tahunAjaran()
{
    return $this->belongsTo(TahunAjaran::class);
}
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function jadmapels()
{
    return $this->hasMany(Jadmapel::class);
}

}


