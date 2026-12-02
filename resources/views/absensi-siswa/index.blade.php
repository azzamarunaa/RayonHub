@extends('layouts.app')
@section('title', 'Absensi Siswa')
@section('subtitle', 'Kelola kehadiran harian siswa rayon secara akurat')

@section('content')
<div x-data="{
        importOpen: false,
        tambah: {{ old('nis') !== null && $errors->any() ? 'true' : 'false' }},
        edit: null,
        urlUbah() { return '{{ url('siswa') }}/' + this.edit.id; }
     }">

{{-- Filter --}}
<form method="GET" class="grid gap-3 md:grid-cols-[1fr_auto_auto_auto_auto_auto] md:items-end">
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Cari siswa</label>
        <div class="relative"><x-icon name="search" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau NIS..." class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-4 outline-none focus:border-brand-500"></div>
    </div>
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Tanggal</label>
        <input type="date" name="tanggal" value="{{ $tanggal->toDateString() }}" onchange="this.form.submit()" class="rounded-xl border border-brand-500 bg-brand-50 px-4 py-3 text-brand-600 outline-none">
    </div>
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Kelas</label>
        <select name="kelas" onchange="this.form.submit()" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none">
            <option value="">Semua kelas</option>
            @foreach ($daftarKelas as $k)<option value="{{ $k }}" @selected($kelas === $k)>{{ $k }}</option>@endforeach
        </select>
    </div>
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Status</label>
        <select name="status" onchange="this.form.submit()" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none">
            <option value="">Semua status</option>
            @foreach (['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa', 'terlambat' => 'Terlambat', 'belum' => 'Belum diisi'] as $v => $l)
                <option value="{{ $v }}" @selected($status === $v)>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <button type="button" @click="tambah = true" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 font-semibold hover:bg-slate-50">
        <x-icon name="plus" class="h-5 w-5" /> Tambah Siswa
    </button>
    <button type="button" @click="importOpen = true" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-500 px-5 py-3 font-semibold text-white shadow-sm shadow-brand-500/30 hover:bg-brand-600">
        <x-icon name="upload" class="h-5 w-5" /> Import Excel
    </button>
</form>

{{-- Ringkasan --}}
<div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-5">
    @foreach ([
        ['hadir', 'Hadir', 'bg-emerald-50 text-emerald-700'],
        ['sakit', 'Sakit', 'bg-violet-50 text-violet-600'],
        ['izin', 'Izin', 'bg-blue-50 text-blue-600'],
        ['alpa', 'Alpa', 'bg-red-50 text-red-500'],
        ['terlambat', 'Terlambat', 'bg-amber-50 text-amber-600'],
    ] as [$k, $l, $w])
        <div class="flex items-center justify-between rounded-2xl px-5 py-5 {{ $w }}">
            <span class="text-sm">{{ $l }}</span><span class="text-3xl font-bold">{{ $ringkasan[$k] ?? 0 }}</span>
        </div>
    @endforeach
</div>

@if (session('import_gagal') && count(session('import_gagal')))
    <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
        <div class="font-semibold">Beberapa baris Excel dilewati:</div>
        <ul class="mt-1 list-inside list-disc">
            @foreach (session('import_gagal') as $baris => $pesan)<li>Baris {{ $baris }}: {{ $pesan }}</li>@endforeach
        </ul>
    </div>
@endif

{{-- Daftar kehadiran --}}
<form method="POST" action="{{ route('absensi-siswa.store') }}" class="mt-4"
      x-data="{
        ids: {},
        get n() { return Object.keys(this.ids).length },
        mark(id) { this.ids[id] = true },
        semuaHadir() {
            this.$root.querySelectorAll('select[data-status]').forEach(s => {
                if (!s.value) { s.value = 'hadir'; s.dispatchEvent(new Event('input', { bubbles: true })); }
            });
        }
      }">
    @csrf
    <input type="hidden" name="tanggal" value="{{ $tanggal->toDateString() }}">
    <input type="hidden" name="q" value="{{ $q }}">
    <input type="hidden" name="kelas" value="{{ $kelas }}">
    <input type="hidden" name="status" value="{{ $status }}">
    <input type="hidden" name="page" value="{{ $siswas->currentPage() }}">

    <div class="rounded-2xl border border-slate-200 bg-white">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
            <div>
                <h3 class="text-lg font-semibold">Daftar Kehadiran</h3>
                <p class="text-sm text-slate-400">{{ $totalSiswa }} siswa • {{ $tanggal->translatedFormat('l, d F Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span x-show="n > 0" x-cloak class="text-sm text-brand-500" x-text="n + ' perubahan belum disimpan'"></span>
                <button type="button" @click="semuaHadir()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Tandai kosong = Hadir</button>
                <button class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600"><x-icon name="save" class="h-4 w-4" /> Simpan Perubahan</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                    <tr><th class="px-6 py-4 font-medium">Nama siswa</th><th class="px-3 py-4 font-medium">Kelas</th><th class="px-3 py-4 font-medium">Status</th><th class="px-3 py-4 font-medium">Waktu</th><th class="px-3 py-4 font-medium">Keterangan</th><th class="px-3 py-4 text-center font-medium">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse ($siswas as $s)
                    @php $a = $absensi->get($s->id); @endphp
                    <tr x-data="{ st: @js($a?->status ?? '') }" @input="mark({{ $s->id }})" class="hover:bg-slate-50/60">
                        <td class="px-6 py-4"><div class="font-semibold">{{ $s->nama }}</div><div class="text-xs text-slate-400">NIS {{ $s->nis }}</div></td>
                        <td class="px-3 py-4 text-slate-600">{{ $s->kelas }}</td>
                        <td class="px-3 py-4">
                            <select name="rows[{{ $s->id }}][status]" data-status x-model="st"
                                    class="rounded-full border px-3 py-1.5 text-xs font-semibold outline-none"
                                    :class="{
                                        'border-emerald-200 bg-emerald-50 text-emerald-700': st === 'hadir',
                                        'border-violet-200 bg-violet-50 text-violet-700': st === 'sakit',
                                        'border-blue-200 bg-blue-50 text-blue-700': st === 'izin',
                                        'border-red-200 bg-red-50 text-red-600': st === 'alpa',
                                        'border-amber-200 bg-amber-50 text-amber-700': st === 'terlambat',
                                        'border-slate-200 bg-white text-slate-500': st === ''
                                    }">
                                <option value="">Belum diisi</option>
                                @foreach (['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa', 'terlambat' => 'Terlambat'] as $v => $l)
                                    <option value="{{ $v }}">{{ $l }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-3 py-4">
                            <input type="time" name="rows[{{ $s->id }}][jam_masuk]" value="{{ $a?->jam_masuk ? substr($a->jam_masuk, 0, 5) : '' }}"
                                   :disabled="!['hadir', 'terlambat'].includes(st)"
                                   class="w-28 rounded-lg border border-slate-200 px-2 py-1.5 text-sm outline-none focus:border-brand-500 disabled:bg-slate-50 disabled:text-slate-300">
                            @if ($a && $a->menit_terlambat > 0)<div class="mt-1 text-[11px] text-amber-600">{{ $a->menit_terlambat }} menit</div>@endif
                        </td>
                        <td class="px-3 py-4">
                            <input type="text" name="rows[{{ $s->id }}][keterangan]" value="{{ $a?->keterangan }}" maxlength="255" placeholder="—"
                                   class="w-full min-w-[12rem] rounded-lg border border-transparent px-2 py-1.5 text-sm outline-none hover:border-slate-200 focus:border-brand-500">
                        </td>
                        <td class="px-3 py-4 text-center">
                            <button type="button" aria-label="Edit data siswa"
                                    @click="edit = @js(['id' => $s->id, 'nis' => $s->nis, 'nama' => $s->nama, 'kelas' => $s->kelas, 'jurusan' => $s->jurusan])"
                                    class="rounded-lg p-2 text-slate-500 hover:bg-slate-100"><x-icon name="edit" class="h-4 w-4" /></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-16 text-center text-slate-400">Belum ada siswa yang cocok. Klik <strong>Tambah Siswa</strong> atau <strong>Import Excel</strong> untuk memasukkan data siswa.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-6 py-4 text-sm text-slate-400"
             @click="if (n > 0 && $event.target.closest('a') && !confirm('Ada perubahan yang belum disimpan. Pindah halaman?')) $event.preventDefault()">
            <span>Menampilkan {{ $siswas->firstItem() ?? 0 }}–{{ $siswas->lastItem() ?? 0 }} dari {{ $siswas->total() }} siswa</span>
            <div>{{ $siswas->links() }}</div>
        </div>
    </div>
</form>

{{-- Modal tambah siswa --}}
<div x-show="tambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4" @keydown.escape.window="tambah = false">
    <form method="POST" action="{{ route('siswa.store') }}" class="w-full max-w-md space-y-4 rounded-2xl bg-white p-6 shadow-2xl" @click.outside="tambah = false">
        @csrf
        <div class="flex items-start justify-between">
            <div><h3 class="text-lg font-semibold">Tambah Siswa</h3><p class="text-sm text-slate-400">Akun login dibuat otomatis: username dan password awal = NIS.</p></div>
            <button type="button" @click="tambah = false" class="text-slate-400 hover:text-slate-600"><x-icon name="x" /></button>
        </div>
        @include('absensi-siswa._form-siswa', ['edit' => false])
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="tambah = false" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600">Batal</button>
            <button class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600"><x-icon name="save" class="h-4 w-4" /> Simpan</button>
        </div>
    </form>
</div>

{{-- Modal edit siswa --}}
<div x-show="edit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4" @keydown.escape.window="edit = null">
    <template x-if="edit">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl" @click.outside="edit = null">
            <form method="POST" :action="urlUbah()" class="space-y-4">
                @csrf @method('PUT')
                <div class="flex items-start justify-between">
                    <div><h3 class="text-lg font-semibold">Edit Data Siswa</h3><p class="text-sm text-slate-400">Perbaiki NIS, nama, atau kelas siswa.</p></div>
                    <button type="button" @click="edit = null" class="text-slate-400 hover:text-slate-600"><x-icon name="x" /></button>
                </div>
                @include('absensi-siswa._form-siswa', ['edit' => true])
                <div class="flex items-center justify-between pt-2">
                    <div class="flex items-center gap-4">
                        <button type="submit" form="nonaktif-siswa" onclick="return confirm('Nonaktifkan siswa ini? Riwayat absensinya tetap tersimpan, tapi tidak bisa login.')" class="text-sm font-semibold text-slate-500 hover:text-slate-700">Nonaktifkan</button>
                        <button type="submit" form="hapus-siswa" onclick="return confirm('HAPUS PERMANEN akun siswa ini? Akun login, absensi, piket, dan catatannya ikut terhapus dan tidak bisa dikembalikan.')" class="inline-flex items-center gap-1.5 text-sm font-semibold text-red-500 hover:text-red-600"><x-icon name="trash" class="h-4 w-4" /> Hapus Akun</button>
                    </div>
                    <div class="flex gap-3">
                        <button type="button" @click="edit = null" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600">Batal</button>
                        <button class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600"><x-icon name="save" class="h-4 w-4" /> Simpan</button>
                    </div>
                </div>
            </form>
            <form id="nonaktif-siswa" method="POST" :action="urlUbah() + '/nonaktif'" class="hidden">@csrf</form>
            <form id="hapus-siswa" method="POST" :action="urlUbah()" class="hidden">@csrf @method('DELETE')</form>
        </div>
    </template>
</div>

{{-- Modal import Excel --}}
<div x-show="importOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4" @keydown.escape.window="importOpen = false">
    <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl" @click.outside="importOpen = false">
        <div class="flex items-start justify-between">
            <div><h3 class="text-lg font-semibold">Import Data Siswa</h3><p class="text-sm text-slate-400">Unggah file Excel berisi daftar siswa rayon.</p></div>
            <button @click="importOpen = false" class="text-slate-400 hover:text-slate-600"><x-icon name="x" /></button>
        </div>
        <form method="POST" action="{{ route('siswa.import') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf
            <div class="rounded-xl bg-blue-50 px-4 py-3 text-sm text-blue-800">
                Baris pertama harus header: <code class="font-semibold">nis, nama, kelas, jurusan</code>. NIS yang sudah ada akan diperbarui, bukan digandakan. Siswa baru otomatis dapat akun (username dan password awal = NIS).
                <a href="{{ route('siswa.template') }}" class="mt-1 block font-semibold underline">Unduh template Excel</a>
            </div>
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="block w-full rounded-xl border border-dashed border-slate-300 p-4 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:font-semibold file:text-brand-600">
            <div class="flex justify-end gap-3">
                <button type="button" @click="importOpen = false" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600">Batal</button>
                <button class="rounded-xl bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600">Import</button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
