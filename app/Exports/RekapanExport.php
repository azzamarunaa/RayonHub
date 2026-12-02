<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RekapanExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Collection $rows, private string $dari, private string $sampai) {}

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Hadir',
            'Sakit',
            'Izin',
            'Alpa',
            'Telat',
            'Persentase Kehadiran',
            'Periode '.$this->dari.' s/d '.$this->sampai,
        ];
    }

    public function map($siswa): array
    {
        $total = $siswa->hadir + $siswa->sakit + $siswa->izin + $siswa->alpa + $siswa->telat;

        $persen = '-';
        if ($total > 0) {
            $hadirDanTelat = $siswa->hadir + $siswa->telat;
            $persen = round(($hadirDanTelat / $total) * 100).'%';
        }

        return [
            (string) $siswa->nis,
            $siswa->nama,
            $siswa->kelas,
            $siswa->hadir,
            $siswa->sakit,
            $siswa->izin,
            $siswa->alpa,
            $siswa->telat,
            $persen,
            '',
        ];
    }
}
