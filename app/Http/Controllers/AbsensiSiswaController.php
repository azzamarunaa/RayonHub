<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Aktivitas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AbsensiSiswaController extends Controller
{
    public function index(Request $request)
    {
        $rayon = $this->rayon();
        $tanggal = $this->parseTanggal($request->query('tanggal'));
        $cari = $request->query('q');
        $kelas = $request->query('kelas');
        $status = $request->query('status');

        $querySiswa = Siswa::where('rayon_id', $rayon->id)->aktif();
        $daftarKelas = (clone $querySiswa)->orderBy('kelas')->distinct()->pluck('kelas');

        $siswas = (clone $querySiswa)
            ->cari($cari)
            ->when($kelas, function ($query) use ($kelas) {
                $query->where('kelas', $kelas);
            })
            ->when($status, function ($query) use ($status, $tanggal) {
                if ($status === 'belum') {
                    return $query->whereDoesntHave('absensis', function ($absenQuery) use ($tanggal) {
                        $absenQuery->whereDate('tanggal', $tanggal);
                    });
                }

                return $query->whereHas('absensis', function ($absenQuery) use ($status, $tanggal) {
                    $absenQuery->whereDate('tanggal', $tanggal)->where('status', $status);
                });
            })
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        $absensi = Absensi::whereDate('tanggal', $tanggal)
            ->whereIn('siswa_id', $siswas->pluck('id'))
            ->get()
            ->keyBy('siswa_id');

        $ringkasan = Absensi::untukRayon($rayon->id)
            ->whereDate('tanggal', $tanggal)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalSiswa = (clone $querySiswa)->count();

        return view('absensi-siswa.index', [
            'rayon' => $rayon,
            'tanggal' => $tanggal,
            'q' => $cari,
            'kelas' => $kelas,
            'status' => $status,
            'daftarKelas' => $daftarKelas,
            'siswas' => $siswas,
            'absensi' => $absensi,
            'ringkasan' => $ringkasan,
            'totalSiswa' => $totalSiswa,
        ]);
    }

    public function store(Request $request)
    {
        $rayon = $this->rayon();

        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'rows' => ['required', 'array'],
            'rows.*.status' => ['nullable', Rule::in(Absensi::STATUS)],
            'rows.*.jam_masuk' => ['nullable', 'date_format:H:i', 'required_if:rows.*.status,terlambat'],
            'rows.*.keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'rows.*.jam_masuk.required_if' => 'Jam masuk wajib diisi untuk siswa yang terlambat.',
            'rows.*.jam_masuk.date_format' => 'Format jam masuk tidak valid.',
            'rows.*.status.in' => 'Status harus Hadir, Sakit, Izin, Alpa, atau Terlambat.',
        ] + $this->pesan(), [
            'tanggal' => 'Tanggal',
        ]);

        $idSiswaValid = Siswa::where('rayon_id', $rayon->id)
            ->whereIn('id', array_keys($data['rows']))
            ->pluck('id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->all();

        $jumlahDisimpan = 0;

        foreach ($data['rows'] as $siswaId => $baris) {
            $siswaId = (int) $siswaId;
            $status = $baris['status'] ?? null;

            if (! in_array($siswaId, $idSiswaValid, true) || ! $status) {
                continue;
            }

            $punyaJamMasuk = in_array($status, ['hadir', 'terlambat'], true);

            Absensi::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'tanggal' => $data['tanggal'],
                ],
                [
                    'status' => $status,
                    'jam_masuk' => $punyaJamMasuk ? ($baris['jam_masuk'] ?? null) : null,
                    'keterangan' => $baris['keterangan'] ?? null,
                    'dicatat_oleh' => $this->pembimbing()->id,
                ]
            );

            $jumlahDisimpan++;
        }

        if ($jumlahDisimpan > 0) {
            $tanggalLabel = $this->parseTanggal($data['tanggal'])->translatedFormat('d M Y');
            Aktivitas::catat($rayon->id, 'absensi', 'Absensi '.$tanggalLabel.' berhasil disimpan');
        }

        $parameter = array_filter($request->only(['tanggal', 'q', 'kelas', 'status', 'page']));

        return redirect()
            ->route('absensi-siswa.index', $parameter)
            ->with('success', 'Absensi berhasil disimpan. '.$jumlahDisimpan.' data siswa telah diperbarui.');
    }
}
