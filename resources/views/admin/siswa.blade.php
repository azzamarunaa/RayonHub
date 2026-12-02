@extends('layouts.app')
@section('title', 'Kelola Siswa')
@section('subtitle', 'Semua siswa di semua rayon')

@section('content')
@php $kosong = ['id' => null, 'rayon_id' => $rayons->first()?->id, 'nis' => '', 'nama' => '', 'kelas' => '', 'jurusan' => '', 'aktif' => true]; @endphp
<div x-data="{
    open: {{ $errors->hasAny(['rayon_id','nis','nama','kelas','jurusan']) ? 'true' : 'false' }},
    f: @js(array_merge($kosong, old() ? collect(old())->only(['rayon_id','nis','nama','kelas','jurusan'])->all() : [])),
    baru() { this.f = @js($kosong); this.open = true },
    ubah(s) { this.f = Object.assign({}, s); this.open = true },
    urlUbah() { return '{{ url('/admin/siswa') }}/' + this.f.id }
}">
    <form method="GET" class="grid gap-3 md:grid-cols-[1fr_auto_auto_auto]">
        <div class="relative"><x-icon name="search" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau NIS..." class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-4 outline-none focus:border-brand-500"></div>
        <select name="rayon" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none">
            <option value="">Semua rayon</option>
            @foreach ($rayons as $r)<option value="{{ $r->id }}" @selected($rayonId == $r->id)>{{ $r->nama }}</option>@endforeach
        </select>
        <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none">
            <option value="">Semua status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="button" @click="baru()" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-600"><x-icon name="plus" class="h-4 w-4" /> Tambah Siswa</button>
    </form>

    <div class="mt-4 rounded-2xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                <tr><th class="px-6 py-4 font-medium">Nama</th><th class="px-3 py-4 font-medium">NIS</th><th class="px-3 py-4 font-medium">Kelas</th><th class="px-3 py-4 font-medium">Rayon</th><th class="px-3 py-4 font-medium">Status</th><th class="px-3 py-4 text-center font-medium">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($siswas as $s)
                <tr class="hover:bg-slate-50/60">
                    <td class="px-6 py-4 font-semibold">{{ $s->nama }}</td>
                    <td class="px-3 py-4 text-slate-500">{{ $s->nis }}</td>
                    <td class="px-3 py-4 text-slate-500">{{ $s->kelas }}</td>
                    <td class="px-3 py-4">{{ $s->rayon->nama }}</td>
                    <td class="px-3 py-4">
                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $s->aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $s->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                        @if ($s->user?->must_change_password)<span class="ml-1 text-xs text-amber-600">belum ganti pw</span>@endif
                    </td>
                    <td class="px-3 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <button type="button" @click="ubah(@js(['id' => $s->id, 'rayon_id' => $s->rayon_id, 'nis' => $s->nis, 'nama' => $s->nama, 'kelas' => $s->kelas, 'jurusan' => $s->jurusan ?? '', 'aktif' => (bool) $s->aktif]))" class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-slate-50" title="Ubah"><x-icon name="edit" class="h-4 w-4" /></button>
                            <form method="POST" action="{{ route('admin.siswa.reset', $s) }}" onsubmit="return confirm(@js('Kembalikan password ' . $s->nama . ' ke NIS?'))">
                                @csrf
                                <button class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-slate-50" title="Reset password ke NIS"><x-icon name="lock" class="h-4 w-4" /></button>
                            </form>
                            <form method="POST" action="{{ route('admin.siswa.destroy', $s) }}" onsubmit="return confirm(@js('HAPUS PERMANEN ' . $s->nama . '? Akun, absensi, piket, dan catatannya ikut terhapus. Tidak bisa dibatalkan.'))">
                                @csrf @method('DELETE')
                                <button class="rounded-lg border border-red-200 p-2 text-red-500 hover:bg-red-50" title="Hapus permanen"><x-icon name="trash" class="h-4 w-4" /></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">Tidak ada siswa.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-3">{{ $siswas->links() }}</div>
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/40 p-4" @keydown.escape.window="open = false">
        <form method="POST" :action="f.id ? urlUbah() : '{{ route('admin.siswa.store') }}'" @click.outside="open = false" class="w-full max-w-lg space-y-4 rounded-2xl bg-white p-6">
            @csrf
            <template x-if="f.id"><input type="hidden" name="_method" value="PUT"></template>
            <h3 class="text-lg font-semibold" x-text="f.id ? 'Ubah Siswa' : 'Tambah Siswa'"></h3>
            <div><label class="mb-1.5 block text-sm text-slate-500">Rayon</label>
                <select name="rayon_id" x-model="f.rayon_id" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">@foreach ($rayons as $r)<option value="{{ $r->id }}">{{ $r->nama }}</option>@endforeach</select></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="mb-1.5 block text-sm text-slate-500">NIS</label><input type="text" name="nis" x-model="f.nis" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
                <div><label class="mb-1.5 block text-sm text-slate-500">Kelas</label><input type="text" name="kelas" x-model="f.kelas" required placeholder="PPLG XI-2" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
            </div>
            <div><label class="mb-1.5 block text-sm text-slate-500">Nama siswa</label><input type="text" name="nama" x-model="f.nama" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
            <div><label class="mb-1.5 block text-sm text-slate-500">Jurusan (opsional)</label><input type="text" name="jurusan" x-model="f.jurusan" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
            <template x-if="f.id">
                <label class="flex items-center gap-2 text-sm">
                    <input type="hidden" name="aktif" value="0">
                    <input type="checkbox" name="aktif" value="1" x-model="f.aktif" class="h-4 w-4 rounded border-slate-300"> Siswa aktif
                </label>
            </template>
            <p x-show="!f.id" class="text-xs text-slate-400">Akun login dibuat otomatis: username = NIS, password awal = NIS.</p>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="open = false" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm">Batal</button>
                <button class="rounded-xl bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
