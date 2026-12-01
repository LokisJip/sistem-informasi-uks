<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataSiswa = [
            [
                'nama' => 'Ahmad Fauzan',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567001',
            ],
            [
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567002',
            ],
            [
                'nama' => 'Dinda Putri',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'P',
                'no_hp' => '081234567003',
            ],
        ];

        foreach ($dataSiswa as $siswa) {
            Siswa::updateOrCreate(
                ['nama' => $siswa['nama'], 'kelas' => $siswa['kelas']],
                $siswa
            );
        }
    }
}
