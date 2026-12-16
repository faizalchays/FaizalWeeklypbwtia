<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        DB::table('mahasiswas')->upsert([
            [
                'name' => 'Faizal',
                'nim' => 13242520020,
                'prodi' => 'Teknologi Informasi',
                'email' => 'mahasiswa1@example.test',
                'nohp' => '083157423336',
                'foto' => 'foto-jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Contoh Mahasiswa 2',
                'nim' => 10000002,
                'prodi' => 'Teknologi Informasi',
                'email' => 'mahasiswa2@example.test',
                'nohp' => '70000000002',
                'foto' => 'foto-dummy-2.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['nim'], ['name', 'prodi', 'email', 'nohp', 'foto', 'updated_at']);
    }
}
