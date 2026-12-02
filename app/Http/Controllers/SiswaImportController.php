<?php

namespace App\Http\Controllers;

use App\Exports\TemplateSiswaExport;
use App\Imports\SiswaImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SiswaImportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(
            ['file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120']],
            $this->pesan(),
            ['file' => 'File Excel']
        );

        $import = new SiswaImport($this->rayon()->id);

        try {
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            return back()->withErrors([
                'file' => 'File tidak bisa dibaca. Pastikan memakai template dan header: nis, nama, kelas, jurusan.',
            ]);
        }

        $pesan = 'Import selesai: '.$import->berhasil.' siswa berhasil diproses.';
        if ($import->akunDibuat > 0) {
            $pesan .= ' '.$import->akunDibuat.' akun siswa dibuat (username & password awal = NIS, wajib diganti saat login pertama).';
        }

        return back()
            ->with('success', $pesan)
            ->with('import_gagal', $import->gagal);
    }

    public function template()
    {
        return Excel::download(new TemplateSiswaExport, 'template-siswa.xlsx');
    }
}
