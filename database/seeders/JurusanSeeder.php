<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jurusans = [
            ['nama_jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nama_jurusan' => 'Teknik Komputer Jaringan'],
            ['nama_jurusan' => 'Desain Komunikasi Visual'],
            ['nama_jurusan' => 'Teknik Kecantikan Kulit dan Rambut'],
            ['nama_jurusan' => 'Teknik Instalasi Tenaga Listrik'],
        ];

        DB::table('jurusan')->insert($jurusans);
    }
}
