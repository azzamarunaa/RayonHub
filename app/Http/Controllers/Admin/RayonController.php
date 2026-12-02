<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rayon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RayonController extends Controller
{
    public function index()
    {
        $rayons = Rayon::withCount([
            'pembimbings',
            'siswas as siswa_aktif' => function ($query) {
                $query->where('aktif', true);
            },
            'areaPikets',
        ])->orderBy('nama')->get();

        return view('admin.rayon', ['rayons' => $rayons]);
    }

    public function store(Request $request)
    {
        Rayon::create($this->validasi($request));

        return back()->with('success', 'Rayon berhasil ditambahkan.');
    }

    public function update(Request $request, Rayon $rayon)
    {
        $rayon->update($this->validasi($request, $rayon));

        return back()->with('success', 'Rayon berhasil diperbarui.');
    }

    // Rayon hanya boleh dihapus kalau masih kosong.
    public function destroy(Rayon $rayon)
    {
        $punyaPembimbing = $rayon->pembimbings()->exists();
        $punyaSiswa = $rayon->siswas()->exists();

        if ($punyaPembimbing || $punyaSiswa) {
            return back()->withErrors([
                'rayon' => 'Rayon '.$rayon->nama.' masih punya pembimbing atau siswa. Pindahkan atau hapus dulu mereka sebelum menghapus rayon.',
            ]);
        }

        $rayon->delete();

        return back()->with('success', 'Rayon dihapus.');
    }

    private function validasi(Request $request, ?Rayon $rayon = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('rayons', 'nama')->ignore($rayon?->id)],
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
        ], [
            'nama.unique' => 'Nama rayon sudah ada.',
            'tahun_ajaran.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
        ] + $this->pesan(), [
            'nama' => 'Nama rayon',
            'tahun_ajaran' => 'Tahun ajaran',
        ]);
    }
}
