@extends('layouts.app')
@section('title', 'Kelola Rayon')
@section('subtitle', 'Tambah, ubah, atau hapus rayon')

@section('content')
<div x-data="{
    open: {{ $errors->hasAny(['nama','tahun_ajaran']) ? 'true' : 'false' }},
    f: { id: null, nama: @js(old('nama', '')), tahun_ajaran: @js(old('tahun_ajaran', '2026/2027')) },
    baru() { this.f = { id: null, nama: '', tahun_ajaran: '2026/2027' }; this.open = true },
    ubah(r) { this.f = { id: r.id, nama: r.nama, tahun_ajaran: r.tahun_ajaran }; this.open = true },
    urlUbah() { return '{{ url('/admin/rayon') }}/' + this.f.id }
}">
    <div class="flex justify-end">
        <button type="button" @click="baru()" class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-600"><x-icon name="plus" class="h-4 w-4" /> Tambah Rayon</button>
    </div>

    <div class="mt-4 rounded-2xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                <tr><th class="px-6 py-4 font-medium">Rayon</th><th class="px-3 py-4 font-medium">Tahun ajaran</th><th class="px-3 py-4 font-medium">Pembimbing</th><th class="px-3 py-4 font-medium">Siswa aktif</th><th class="px-3 py-4 font-medium">Area piket</th><th class="px-3 py-4 text-center font-medium">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($rayons as $r)
                <tr class="hover:bg-slate-50/60">
                    <td class="px-6 py-4 font-semibold">{{ $r->nama }}</td>
                    <td class="px-3 py-4 text-slate-500">{{ $r->tahun_ajaran }}</td>
                    <td class="px-3 py-4">{{ $r->pembimbings_count }}</td>
                    <td class="px-3 py-4">{{ $r->siswa_aktif }}</td>
                    <td class="px-3 py-4">{{ $r->area_pikets_count }}</td>
                    <td class="px-3 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <button type="button" @click="ubah(@js(['id' => $r->id, 'nama' => $r->nama, 'tahun_ajaran' => $r->tahun_ajaran]))" class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-slate-50" title="Ubah"><x-icon name="edit" class="h-4 w-4" /></button>
                            <form method="POST" action="{{ route('admin.rayon.destroy', $r) }}" onsubmit="return confirm(@js('Hapus ' . $r->nama . '? Hanya bisa jika rayon kosong.'))">
                                @csrf @method('DELETE')
                                <button class="rounded-lg border border-red-200 p-2 text-red-500 hover:bg-red-50" title="Hapus"><x-icon name="trash" class="h-4 w-4" /></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">Belum ada rayon.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4" @keydown.escape.window="open = false">
        <form method="POST" :action="f.id ? urlUbah() : '{{ route('admin.rayon.store') }}'" @click.outside="open = false" class="w-full max-w-md space-y-4 rounded-2xl bg-white p-6">
            @csrf
            <template x-if="f.id"><input type="hidden" name="_method" value="PUT"></template>
            <h3 class="text-lg font-semibold" x-text="f.id ? 'Ubah Rayon' : 'Tambah Rayon'"></h3>
            <div><label class="mb-1.5 block text-sm text-slate-500">Nama rayon</label>
                <input type="text" name="nama" x-model="f.nama" required maxlength="100" placeholder="Rayon Cicurug 7" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
            <div><label class="mb-1.5 block text-sm text-slate-500">Tahun ajaran</label>
                <input type="text" name="tahun_ajaran" x-model="f.tahun_ajaran" required placeholder="2026/2027" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="open = false" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm">Batal</button>
                <button class="rounded-xl bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
