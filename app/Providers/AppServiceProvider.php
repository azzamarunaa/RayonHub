<?php

namespace App\Providers;

use App\Models\Aktivitas;
use App\Models\Catatan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        // Data ini dipakai di layout (menu, nama user, notifikasi).
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();

            $ctx = [
                'nama' => '',
                'peran' => '',
                'inisial' => '',
                'rayonNama' => '',
                'tahun' => '',
                'nav' => [],
                'profilUrl' => null,
                'notifs' => collect(),
                'adaBaru' => false,
            ];

            if (! $user) {
                $view->with('ctx', $ctx);

                return;
            }

            if ($user->role === 'siswa') {
                $ctx = $this->buatContextSiswa($user, $ctx);
            } elseif ($user->role === 'admin') {
                $ctx = $this->buatContextAdmin($user, $ctx);
            } else {
                $ctx = $this->buatContextPembimbing($user, $ctx);
            }

            $view->with('ctx', $ctx);
        });
    }

    private function buatContextSiswa($user, array $ctx): array
    {
        $siswa = $user->siswa()->with('rayon')->first();
        if (! $siswa) {
            return $ctx;
        }

        $catatan = Catatan::where('siswa_id', $siswa->id)
            ->whereIn('status', ['terkirim', 'dibaca'])
            ->latest('dikirim_pada')
            ->latest('id')
            ->take(5)
            ->get();

        $notifs = $catatan->map(function ($item) {
            $waktu = $item->dikirim_pada ? $item->dikirim_pada : $item->created_at;

            return [
                'teks' => 'Catatan: '.$item->judul,
                'waktu' => $waktu->translatedFormat('d M, H.i'),
                'baru' => $item->status === 'terkirim',
            ];
        });

        $ctx['nama'] = $siswa->nama;
        $ctx['peran'] = 'Siswa - '.$siswa->kelas;
        $ctx['inisial'] = $siswa->inisial;
        $ctx['rayonNama'] = $siswa->rayon ? $siswa->rayon->nama : null;
        $ctx['tahun'] = $siswa->rayon ? $siswa->rayon->tahun_ajaran : null;
        $ctx['profilUrl'] = route('siswa.password');
        $ctx['nav'] = [
            ['siswa.beranda', 'Beranda', 'grid', 'siswa.beranda'],
            ['siswa.absensi', 'Absensi & Rekapan', 'clipboard-check', 'siswa.absensi'],
            ['siswa.piket', 'Jadwal Piket', 'calendar-check', 'siswa.piket'],
            ['siswa.ketepatan', 'Ketepatan Waktu', 'clock', 'siswa.ketepatan'],
            ['siswa.catatan', 'Catatan Pembimbing', 'edit', 'siswa.catatan*'],
        ];
        $ctx['notifs'] = $notifs;
        $ctx['adaBaru'] = $catatan->contains(function ($item) {
            return $item->status === 'terkirim';
        });

        return $ctx;
    }

    private function buatContextAdmin($user, array $ctx): array
    {
        $aktivitas = Aktivitas::latest()->take(5)->get();

        $notifs = $aktivitas->map(function ($item) {
            return [
                'teks' => $item->deskripsi,
                'waktu' => $item->waktu,
                'baru' => $item->created_at->isToday(),
            ];
        });

        $ctx['nama'] = $user->name;
        $ctx['peran'] = 'Admin / Developer';
        $ctx['inisial'] = $this->buatInisial($user->name);
        $ctx['rayonNama'] = 'Panel Admin';
        $ctx['tahun'] = '';
        $ctx['profilUrl'] = route('admin.password');
        $ctx['nav'] = [
            ['admin.dashboard', 'Dashboard', 'grid', 'admin.dashboard'],
            ['admin.rayon.index', 'Rayon', 'building', 'admin.rayon.*'],
            ['admin.pembimbing.index', 'Pembimbing', 'user-check', 'admin.pembimbing.*'],
            ['admin.siswa.index', 'Siswa', 'users', 'admin.siswa.*'],
        ];
        $ctx['notifs'] = $notifs;
        $ctx['adaBaru'] = $aktivitas->contains(function ($item) {
            return $item->created_at->isToday();
        });

        return $ctx;
    }

    private function buatContextPembimbing($user, array $ctx): array
    {
        $pembimbing = $user->pembimbing()->with('rayon')->first();
        if (! $pembimbing) {
            return $ctx;
        }

        $aktivitas = Aktivitas::where('rayon_id', $pembimbing->rayon_id)
            ->latest()
            ->take(5)
            ->get();

        $notifs = $aktivitas->map(function ($item) {
            return [
                'teks' => $item->deskripsi,
                'waktu' => $item->waktu,
                'baru' => $item->created_at->isToday(),
            ];
        });

        $ctx['nama'] = $pembimbing->nama_lengkap;
        $ctx['peran'] = $pembimbing->jabatan;
        $ctx['inisial'] = $pembimbing->inisial;
        $ctx['rayonNama'] = $pembimbing->rayon ? $pembimbing->rayon->nama : null;
        $ctx['tahun'] = $pembimbing->rayon ? $pembimbing->rayon->tahun_ajaran : null;
        $ctx['profilUrl'] = route('profil.show');
        $ctx['nav'] = [
            ['dashboard', 'Dashboard', 'grid', 'dashboard*'],
            ['absensi-siswa.index', 'Absensi Siswa', 'clipboard-check', 'absensi-siswa.*'],
            ['jadwal-piket.index', 'Jadwal Piket', 'calendar', 'jadwal-piket.*'],
            ['absensi-piket.index', 'Absensi Piket', 'calendar-check', 'absensi-piket.*'],
            ['rekapan.index', 'Rekapan Siswa', 'table', 'rekapan.*'],
            ['ketepatan.index', 'Ketepatan Waktu', 'clock', 'ketepatan.*'],
            ['catatan.index', 'Catatan Pembimbing', 'edit', 'catatan.*'],
            ['akun-siswa.index', 'Akun Siswa', 'users', 'akun-siswa.*'],
            ['profil.show', 'Profil', 'user', 'profil.*'],
        ];
        $ctx['notifs'] = $notifs;
        $ctx['adaBaru'] = $aktivitas->contains(function ($item) {
            return $item->created_at->isToday();
        });

        return $ctx;
    }

    private function buatInisial(string $nama): string
    {
        $namaBersih = trim($nama);
        if ($namaBersih === '') {
            return '';
        }

        $kataKata = preg_split('/\s+/', $namaBersih);
        $duaKata = array_slice($kataKata, 0, 2);

        $hasil = '';
        foreach ($duaKata as $kata) {
            $hasil .= mb_strtoupper(mb_substr($kata, 0, 1));
        }

        return $hasil;
    }
}
