<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use App\Models\Catatan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CatatanController extends Controller
{
    public function index(Request $request)
    {
        $pembimbing = $this->pembimbing();
        $cari = $request->query('q');

        $status = $request->query('status');
        if (! in_array($status, Catatan::STATUS, true)) {
            $status = null;
        }

        $urut = $request->query('urut') === 'terlama' ? 'asc' : 'desc';

        $riwayat = Catatan::with('siswa')
            ->where('pembimbing_id', $pembimbing->id)
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->where('judul', 'like', '%'.$cari.'%')
                        ->orWhereHas('siswa', function ($siswaQuery) use ($cari) {
                            $siswaQuery->where('nama', 'like', '%'.$cari.'%');
                        });
                });
            })
            ->orderBy('tanggal', $urut)
            ->orderBy('id', $urut)
            ->paginate(6)
            ->withQueryString();

        $jumlahBulanIni = Catatan::where('pembimbing_id', $pembimbing->id)
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->count();

        $siswas = Siswa::where('rayon_id', $pembimbing->rayon_id)
            ->aktif()
            ->orderBy('nama')
            ->get(['id', 'nama', 'kelas']);

        return view('catatan.index', [
            'q' => $cari,
            'status' => $status,
            'urut' => $urut,
            'riwayat' => $riwayat,
            'jumlahBulanIni' => $jumlahBulanIni,
            'siswas' => $siswas,
        ]);
    }

    public function store(Request $request)
    {
        $pembimbing = $this->pembimbing();
        $kirimSekarang = $request->input('aksi') === 'kirim';

        $data = $request->validate([
            'siswa_id' => ['required', Rule::exists('siswas', 'id')->where('rayon_id', $pembimbing->rayon_id)],
            'judul' => ['required', 'string', 'max:150'],
            'isi' => [$kirimSekarang ? 'required' : 'nullable', 'string', 'max:500'],
            'tanggal' => ['required', 'date'],
            'kirim_notifikasi' => ['nullable', 'boolean'],
        ], $this->pesan(), [
            'siswa_id' => 'Siswa',
            'judul' => 'Judul catatan',
            'isi' => 'Isi catatan',
            'tanggal' => 'Tanggal',
        ]);

        $catatan = Catatan::create([
            'siswa_id' => $data['siswa_id'],
            'pembimbing_id' => $pembimbing->id,
            'judul' => $data['judul'],
            'isi' => $data['isi'] ?? '',
            'tanggal' => $data['tanggal'],
            'kirim_notifikasi' => $request->boolean('kirim_notifikasi'),
            'status' => $kirimSekarang ? 'terkirim' : 'draf',
            'dikirim_pada' => $kirimSekarang ? now() : null,
        ]);

        if ($kirimSekarang) {
            Aktivitas::catat($pembimbing->rayon_id, 'catatan', 'Catatan untuk '.$catatan->siswa->nama.' dikirim');
            $pesan = 'Catatan berhasil dikirim.';
        } else {
            $pesan = 'Catatan disimpan sebagai draf.';
        }

        return redirect()->route('catatan.index')->with('success', $pesan);
    }

    public function kirim(Catatan $catatan)
    {
        $this->pastikanMilik($catatan);

        if ($catatan->status !== 'draf') {
            return back();
        }

        if (trim($catatan->isi) === '') {
            return back()->withErrors(['isi' => 'Isi catatan belum diisi, tidak bisa dikirim.']);
        }

        $catatan->update([
            'status' => 'terkirim',
            'dikirim_pada' => now(),
        ]);

        Aktivitas::catat($this->pembimbing()->rayon_id, 'catatan', 'Catatan untuk '.$catatan->siswa->nama.' dikirim');

        return back()->with('success', 'Catatan berhasil dikirim.');
    }

    public function destroy(Catatan $catatan)
    {
        $this->pastikanMilik($catatan);
        $catatan->delete();

        return back()->with('success', 'Catatan dihapus.');
    }

    private function pastikanMilik(Catatan $catatan): void
    {
        abort_unless($catatan->pembimbing_id === $this->pembimbing()->id, 403);
    }
}
