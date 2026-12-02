<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Services\AkunSiswaService;
use Illuminate\Http\Request;

class AkunSiswaController extends Controller
{
    public function index(Request $request)
    {
        $rayon = $this->rayon();
        $cari = $request->query('q');

        $status = $request->query('status');
        if (! in_array($status, ['sudah', 'belum'], true)) {
            $status = null;
        }

        $queryDasar = Siswa::where('rayon_id', $rayon->id)->aktif();
        $totalSiswa = (clone $queryDasar)->count();
        $belumPunya = (clone $queryDasar)->whereNull('user_id')->count();

        $siswasQuery = (clone $queryDasar)->cari($cari)->with('user:id,must_change_password');

        if ($status === 'sudah') {
            $siswasQuery->whereNotNull('user_id');
        } elseif ($status === 'belum') {
            $siswasQuery->whereNull('user_id');
        }

        $siswas = $siswasQuery->orderBy('nama')->paginate(15)->withQueryString();

        return view('akun-siswa.index', [
            'q' => $cari,
            'status' => $status,
            'siswas' => $siswas,
            'totalSiswa' => $totalSiswa,
            'belumPunya' => $belumPunya,
        ]);
    }

    // Buat akun untuk semua siswa yang belum punya akun.
    public function buatSemua(AkunSiswaService $akunService)
    {
        set_time_limit(0);

        $siswas = Siswa::where('rayon_id', $this->rayon()->id)
            ->aktif()
            ->whereNull('user_id')
            ->get();

        if ($siswas->isEmpty()) {
            return back()->with('success', 'Semua siswa sudah punya akun.');
        }

        foreach ($siswas as $siswa) {
            $akunService->buat($siswa);
        }

        return back()->with('success', $siswas->count().' akun siswa dibuat. Username dan password awal = NIS, wajib diganti saat login pertama.');
    }

    // Reset password siswa kembali ke NIS.
    public function reset(Siswa $siswa, AkunSiswaService $akunService)
    {
        abort_unless($siswa->rayon_id === $this->rayon()->id, 403);

        $akunService->buat($siswa);

        return back()->with('success', 'Password '.$siswa->nama.' dikembalikan ke NIS ('.$siswa->nis.'). Siswa wajib menggantinya saat login.');
    }
}
