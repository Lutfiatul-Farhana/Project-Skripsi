<?php

namespace App\Models;

use App\Models\Jadmapel;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Guru extends Authenticatable
{
    //
    use Notifiable;
    protected $table = 'gurus';

    protected $fillable = [
        'nama', 'email', 'password', 'password_plain', 
        'jenis_kelamin', 'pendidikan', 'alamat', 'no_tlp'
    ];

    protected $hidden = [
        'password',
    ];

    // Guru punya banyak jadwal
    public function jadmapels()
    {
        return $this->hasMany(Jadmapel::class, 'guru_id');
    }
}
