<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RayonSeeder::class,   // rayon, akun pembimbing, area piket
            SiswaSeeder::class,   // 36 siswa dummy (nanti diganti import Excel)
            DemoDataSeeder::class, // absensi, piket, catatan, aktivitas contoh
        ]);
    }
}
