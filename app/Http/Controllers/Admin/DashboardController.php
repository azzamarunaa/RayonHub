<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Aktivitas;
use App\Models\Catatan;
use App\Models\Pembimbing;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stat = [
            'rayon' => Rayon::count(),
            'pembimbing' => Pembimbing::count(),
            'siswa' => Siswa::where('aktif', true)->count(),
            'siswa_nonaktif' => Siswa::where('aktif', false)->count(),
            'belum_ganti' => User::where('role', 'siswa')->where('must_change_password', true)->count(),
            'absensi_hari_ini' => Absensi::whereDate('tanggal', today())->count(),
            'catatan' => Catatan::count(),
        ];

        $rayons = Rayon::withCount([
            'pembimbings',
            'siswas as siswa_aktif' => function ($query) {
                $query->where('aktif', true);
            },
        ])->orderBy('nama')->get();

        $aktivitas = Aktivitas::with('rayon')->latest()->take(8)->get();

        return view('admin.dashboard', [
            'stat' => $stat,
            'rayons' => $rayons,
            'aktivitas' => $aktivitas,
        ]);
    }
}
