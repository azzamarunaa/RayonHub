@extends('layouts.app')
@section('title', 'Jadwal Piket')
@section('subtitle', 'Atur siapa yang piket tiap hari, Senin sampai Jumat')

@section('content')
<div x-data="{
    open: {{ $errors->any() ? 'true' : 'false' }},
    hari: @js((int) old('hari', 1)),
    area: @js((int) old('area_piket_id', $areas->first()?->id)),
    pilih(h, a) { this.hari = h; this.area = a; this.open = true }
}">
    <div class="flex items-start gap-2 rounded-xl bg-slate-100 px-4 py-3 text-sm text-slate-600">
        <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
        <span>Jadwal ini berulang tiap minggu. Pada menu <strong>Absensi Piket</strong>, petugas hari itu otomatis muncul dan tinggal ditandai hadir atau tidak hadir.</span>
    </div>

    <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($hari as $no => $nama)
            @php $isi = $jadwal->get($no, collect()); @endphp
            <div class="rounded-2xl border border-slate-200 bg-white">
                <div class="border-b border-slate-100 px-5 py-4">
                    <div class="font-semibold">{{ $nama }}</div>
                    <div class="text-xs text-slate-400">{{ $isi->count() }} petugas</div>
                </div>
                @foreach ($areas as $a)
                    @php $petugas = $isi->where('area_piket_id', $a->id); @endphp
                    <div class="border-b border-slate-100 last:border-0">
                        <div class="flex items-center justify-between bg-slate-50 px-5 py-2.5">
                            <span class="text-sm font-semibold text-slate-600">{{ $a->nama }}</span>
                            <button type="button" @click="pilih({{ $no }}, {{ $a->id }})" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-600 hover:text-brand-700"><x-icon name="plus" class="h-4 w-4" /> Tambah</button>
                        </div>
                        @forelse ($petugas as $j)
                            <div class="flex items-center justify-between gap-3 px-5 py-2.5 text-sm">
                                <div><div class="font-medium">{{ $j->siswa->nama }}</div><div class="text-xs text-slate-400">{{ $j->siswa->kelas }}</div></div>
                                <form method="POST" action="{{ route('jadwal-piket.destroy', $j) }}" onsubmit="return confirm(@js('Hapus ' . $j->siswa->nama . ' dari piket hari ' . $nama . '?'))">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg p-2 text-red-500 hover:bg-red-50" aria-label="Hapus"><x-icon name="trash" class="h-4 w-4" /></button>
                                </form>
                            </div>
                        @empty
                            <div class="px-5 py-4 text-sm text-slate-400">Belum ada petugas.</div>
                        @endforelse
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/40 p-4" @keydown.escape.window="open = false">
        <form method="POST" action="{{ route('jadwal-piket.store') }}" @click.outside="open = false" class="w-full max-w-lg space-y-4 rounded-2xl bg-white p-6 shadow-2xl">
            @csrf
            <div class="flex items-start justify-between">
                <div><h3 class="text-lg font-semibold">Tambah Petugas Piket</h3><p class="text-sm text-slate-400">Centang siswa yang piket pada hari dan area ini.</p></div>
                <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600"><x-icon name="x" /></button>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div><label class="mb-1.5 block text-sm text-slate-500">Hari</label>
                    <select name="hari" x-model.number="hari" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
                        @foreach ($hari as $no => $nama)<option value="{{ $no }}">{{ $nama }}</option>@endforeach
                    </select></div>
                <div><label class="mb-1.5 block text-sm text-slate-500">Area</label>
                    <select name="area_piket_id" x-model.number="area" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
                        @foreach ($areas as $a)<option value="{{ $a->id }}">{{ $a->nama }}</option>@endforeach
                    </select></div>
            </div>
            <div>
                <label class="mb-1.5 block text-sm text-slate-500">Siswa</label>
                <div class="max-h-64 space-y-1 overflow-y-auto rounded-xl border border-slate-200 p-2">
                    @foreach ($siswas as $s)
                        <label class="flex cursor-pointer items-center gap-3 rounded-lg px-2 py-2 text-sm hover:bg-slate-50">
                            <input type="checkbox" name="siswa_id[]" value="{{ $s->id }}" @checked(in_array($s->id, (array) old('siswa_id', []))) class="h-4 w-4 rounded border-slate-300">
                            <span>{{ $s->nama }} <span class="text-slate-400">— {{ $s->kelas }}</span></span>
                        </label>
                    @endforeach
                </div>
                <p class="mt-1 text-xs text-slate-400">Satu siswa hanya punya satu area per hari. Jika sudah terjadwal di hari itu, areanya akan dipindah.</p>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="open = false" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600">Batal</button>
                <button class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600"><x-icon name="save" class="h-4 w-4" /> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
