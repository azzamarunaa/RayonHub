<?php

namespace Database\Seeders;

use App\Models\Rayon;
use App\Models\Siswa;
use Faker\Factory;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $rayon = Rayon::where('nama', 'Rayon Cicurug 7')->firstOrFail();
        $faker = Factory::create('id_ID');
        $faker->seed(2026); // hasil sama setiap seed

        $kelas = ['PPLG XI-1', 'PPLG XI-3', 'PPLG XI-5', 'TJKT XI-3', 'DKV XI-2'];

        for ($i = 1; $i <= 36; $i++) {
            $k = $kelas[$i % count($kelas)];
            Siswa::updateOrCreate(
                ['nis' => sprintf('2026%04d', $i)],
                [
                    'rayon_id' => $rayon->id,
                    'nama' => $faker->name(),
                    'kelas' => $k,
                    'jurusan' => strtok($k, ' '),
                    'aktif' => true,
                ]
            );
        }
    }
}
