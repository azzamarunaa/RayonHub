<?php

return [
    // Siswa yang masuk lewat jam ini dihitung terlambat (Dashboard: masuk 07.18 = 18 menit)
    'batas_jam_masuk' => env('RAYONHUB_BATAS_JAM_MASUK', '07:00'),

    'sekolah' => env('RAYONHUB_SEKOLAH', 'SMK Wikrama Bogor'),

    // Area piket tetap: hanya dua
    'area_piket' => ['Ruang Rayon', 'Perpustakaan'],

    // Hari piket (ISO: 1 = Senin ... 5 = Jumat)
    'hari_piket' => [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat'],

    // Pilihan jabatan pada halaman Profil
    'jabatan' => ['Pembimbing Rayon', 'Wakil Pembimbing Rayon', 'Ketua Rayon'],
];
