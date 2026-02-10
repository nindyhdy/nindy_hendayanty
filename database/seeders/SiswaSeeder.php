<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Siswa::create([
            'kelas_id'       => 1, 
            'nis'            => '-',
            'nama_siswa'     => 'nindy h',
            'jeins_kelamin'  => 'P',
            'tangal_lahir'   => '-',
            'alamat'         => 'Ciamis',
            'email'          => '-',
            'no_telepon'     => '-',
        ]);
    }
}
