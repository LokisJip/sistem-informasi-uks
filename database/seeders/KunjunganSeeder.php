<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class KunjunganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Kunjungan::count() > 0) {
            return;
        }

        $siswaList = Siswa::all()->keyBy('nama');
        $obatList = Obat::all()->keyBy('nama_obat');

        $riwayat = [
            [
                'siswa_id' => $siswaList['Ahmad Fauzan']->id,
                'obat_id' => $obatList['Paracetamol']->id,
                'tanggal_kunjungan' => Carbon::now()->subDays(2)->toDateString(),
                'keluhan' => 'Demam ringan dan pusing setelah olahraga.',
                'jumlah_obat' => 1,
            ],
            [
                'siswa_id' => $siswaList['Rizky Pratama']->id,
                'obat_id' => $obatList['Antasida']->id,
                'tanggal_kunjungan' => Carbon::now()->subDay()->toDateString(),
                'keluhan' => 'Nyeri lambung / maag karena belum sarapan.',
                'jumlah_obat' => 1,
            ],
            [
                'siswa_id' => $siswaList['Dinda Putri']->id,
                'obat_id' => $obatList['Plester Luka']->id,
                'tanggal_kunjungan' => Carbon::now()->toDateString(),
                'keluhan' => 'Luka gores ringan pada jari tangan.',
                'jumlah_obat' => 2,
            ],
        ];

        foreach ($riwayat as $item) {
            Kunjungan::create($item);
        }
    }
}
