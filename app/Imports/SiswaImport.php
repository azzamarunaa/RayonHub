<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Services\AkunSiswaService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

// Import data siswa dari file Excel.
class SiswaImport implements SkipsEmptyRows, ToCollection, WithHeadingRow
{
    public int $berhasil = 0;

    public array $gagal = [];

    public int $akunDibuat = 0;

    public function __construct(private int $rayonId) {}

    public function collection(Collection $rows): void
    {
        // Proses import bisa lama karena membuat akun user.
        set_time_limit(0);

        foreach ($rows as $index => $row) {
            $nomorBaris = $index + 2; // +2 karena baris 1 adalah header.

            $data = [
                'nis' => trim((string) ($row['nis'] ?? '')),
                'nama' => trim((string) ($row['nama'] ?? '')),
                'kelas' => trim((string) ($row['kelas'] ?? '')),
                'jurusan' => trim((string) ($row['jurusan'] ?? '')),
            ];

            $validator = Validator::make($data, [
                'nis' => 'required|max:20',
                'nama' => 'required|max:100',
                'kelas' => 'required|max:20',
                'jurusan' => 'nullable|max:50',
            ]);

            if ($validator->fails()) {
                $this->gagal[$nomorBaris] = $validator->errors()->first();

                continue;
            }

            if ($data['jurusan'] === '') {
                $data['jurusan'] = strtok($data['kelas'], ' ');
            }

            $siswa = Siswa::updateOrCreate(
                ['nis' => $data['nis']],
                [
                    'nama' => $data['nama'],
                    'kelas' => $data['kelas'],
                    'jurusan' => $data['jurusan'],
                    'rayon_id' => $this->rayonId,
                    'aktif' => true,
                ]
            );

            // Kalau siswa belum punya akun login, buat otomatis.
            if (! $siswa->user_id) {
                $akunService = app(AkunSiswaService::class);
                $akunService->buat($siswa);
                $this->akunDibuat++;
            }

            $this->berhasil++;
        }
    }
}
