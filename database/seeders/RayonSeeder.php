<?php

namespace Database\Seeders;

use App\Models\AreaPiket;
use App\Models\Pembimbing;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RayonSeeder extends Seeder
{
    public function run(): void
    {
        $rayon = Rayon::firstOrCreate(
            ['nama' => 'Rayon Cicurug 7'],
            ['tahun_ajaran' => '2026/2027']
        );

        $user = User::updateOrCreate(
            ['email' => 'yayu@rayonhub.test'],
            [
                'name' => 'Yayu Sri Rahayu',
                'password' => Hash::make('password'),
                'role' => 'pembimbing',
            ]
        );

        Pembimbing::updateOrCreate(
            ['user_id' => $user->id],
            [
                'rayon_id' => $rayon->id,
                'nama_lengkap' => 'Yayu Sri Rahayu',
                'gelar' => 'S.Pd',
                'no_telp' => '081234567890',
                'jabatan' => 'Pembimbing Rayon',
            ]
        );

        foreach (config('rayonhub.area_piket') as $nama) {
            AreaPiket::firstOrCreate(['rayon_id' => $rayon->id, 'nama' => $nama]);
        }
    }
}
