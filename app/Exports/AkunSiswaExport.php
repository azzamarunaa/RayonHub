<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AkunSiswaExport implements FromArray, ShouldAutoSize, WithHeadings
{
    public function __construct(private array $akun) {}

    public function headings(): array
    {
        return ['NIS (username)', 'Nama', 'Kelas', 'Password awal'];
    }

    public function array(): array
    {
        $hasil = [];

        foreach ($this->akun as $dataAkun) {
            $hasil[] = [
                (string) $dataAkun['nis'],
                $dataAkun['nama'],
                $dataAkun['kelas'],
                $dataAkun['password'],
            ];
        }

        return $hasil;
    }
}
