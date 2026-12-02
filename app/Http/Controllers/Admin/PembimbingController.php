<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Catatan;
use App\Models\Pembimbing;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PembimbingController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('q');
        $rayonId = $request->query('rayon');

        $pembimbings = Pembimbing::with(['user', 'rayon'])
            ->withCount('catatans')
            ->when($rayonId, function ($query) use ($rayonId) {
                $query->where('rayon_id', $rayonId);
            })
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->where('nama_lengkap', 'like', '%'.$cari.'%')
                        ->orWhereHas('user', function ($userQuery) use ($cari) {
                            $userQuery->where('email', 'like', '%'.$cari.'%');
                        });
                });
            })
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        $rayons = Rayon::orderBy('nama')->get();
        $jabatans = config('rayonhub.jabatan', []);

        return view('admin.pembimbing', [
            'pembimbings' => $pembimbings,
            'rayons' => $rayons,
            'jabatans' => $jabatans,
            'q' => $cari,
            'rayonId' => $rayonId,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama_lengkap'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'pembimbing',
            ]);

            Pembimbing::create([
                'user_id' => $user->id,
                'rayon_id' => $data['rayon_id'],
                'nama_lengkap' => $data['nama_lengkap'],
                'gelar' => $data['gelar'] ?? null,
                'no_telp' => $data['no_telp'] ?? null,
                'jabatan' => $data['jabatan'],
            ]);
        });

        return back()->with('success', 'Akun pembimbing '.$data['nama_lengkap'].' dibuat. Login dengan email '.$data['email'].'.');
    }

    public function update(Request $request, Pembimbing $pembimbing)
    {
        $data = $this->validasi($request, $pembimbing);

        DB::transaction(function () use ($data, $pembimbing) {
            $dataUser = [
                'name' => $data['nama_lengkap'],
                'email' => $data['email'],
            ];

            if (! empty($data['password'])) {
                $dataUser['password'] = $data['password'];
            }

            $pembimbing->user->update($dataUser);

            $pembimbing->update([
                'rayon_id' => $data['rayon_id'],
                'nama_lengkap' => $data['nama_lengkap'],
                'gelar' => $data['gelar'] ?? null,
                'no_telp' => $data['no_telp'] ?? null,
                'jabatan' => $data['jabatan'],
            ]);
        });

        $pesan = 'Data pembimbing berhasil diperbarui.';
        if (! empty($data['password'])) {
            $pesan .= ' Password sudah diganti.';
        }

        return back()->with('success', $pesan);
    }

    // Hapus akun pembimbing. Catatan miliknya ikut terhapus karena relasi cascade.
    public function destroy(Pembimbing $pembimbing)
    {
        $nama = $pembimbing->nama_lengkap;
        $jumlahCatatan = Catatan::where('pembimbing_id', $pembimbing->id)->count();

        DB::transaction(function () use ($pembimbing) {
            $pembimbing->user->delete();
        });

        return back()->with('success', 'Akun pembimbing '.$nama.' dihapus ('.$jumlahCatatan.' catatannya ikut terhapus).');
    }

    private function validasi(Request $request, ?Pembimbing $pembimbing = null): array
    {
        return $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'gelar' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pembimbing?->user_id)],
            'no_telp' => ['nullable', 'regex:/^(\+?62|0)[0-9\s\-]{8,16}$/'],
            'rayon_id' => ['required', Rule::exists('rayons', 'id')],
            'jabatan' => ['required', Rule::in(config('rayonhub.jabatan', []))],
            'password' => [$pembimbing ? 'nullable' : 'required', 'string', Password::min(6)],
        ], [
            'no_telp.regex' => 'Format nomor telepon tidak valid (contoh: 0812 7834 2190).',
            'password.required' => 'Password awal wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ] + $this->pesan(), [
            'nama_lengkap' => 'Nama lengkap',
            'gelar' => 'Gelar',
            'email' => 'Email',
            'no_telp' => 'Nomor telepon',
            'rayon_id' => 'Rayon',
            'jabatan' => 'Jabatan',
            'password' => 'Password',
        ]);
    }
}
