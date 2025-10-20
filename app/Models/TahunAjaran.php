<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'tahun_ajarans'; //nama tabelnya
    protected $fillable = ['tahun', 'semester'];
    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }

    public function jadmapels()
{
    return $this->hasMany(Jadmapel::class);
}
}
