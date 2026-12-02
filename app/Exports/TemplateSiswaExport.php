<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TemplateSiswaExport implements FromArray, ShouldAutoSize, WithHeadings
{
    public function headings(): array
    {
        return ['nis', 'nama', 'kelas', 'jurusan'];
    }

    public function array(): array
    {
        return [
            ['202611084', 'Contoh Nama Siswa', 'PPLG XI-1', 'PPLG'],
        ];
    }
}
