<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $userData = [
            [
                'name'=>'Akademik',
                'email'=>'akademik@gmail.com',
                'role'=>'akademik',
                'password'=>bcrypt('12345678')
            ],
            [
                'name'=>'Guru',
                'email'=>'guru@gmail.com',
                'role'=>'guru',
                'password'=>bcrypt('12345678')
            ],
            [
                'name'=>'Kepala Sekolah',
                'email'=>'kepsek@gmail.com',
                'role'=>'kepala_sekolah',
                'password'=>bcrypt('12345678')
            ],
        ];

        foreach($userData as $key => $val){
            User::create($val);
        }
    }
}
