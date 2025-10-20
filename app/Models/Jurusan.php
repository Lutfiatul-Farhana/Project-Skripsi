<?php

namespace App\Models;

use App\Models\Mapel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jurusan extends Model
{
    use HasFactory;

    protected $table = 'jurusans';
    protected $fillable = ['nama_jurusan'];

    public function mapels()
    {
        return $this->hasMany(Mapel::class);
    }
}
