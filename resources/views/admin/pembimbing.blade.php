@extends('layouts.app')
@section('title', 'Kelola Pembimbing')
@section('subtitle', 'Buat akun, reset password, atau hapus pembimbing')

@section('content')
@php $kosong = ['id' => null, 'nama_lengkap' => '', 'gelar' => '', 'email' => '', 'no_telp' => '', 'rayon_id' => $rayons->first()?->id, 'jabatan' => $jabatans[0] ?? '', 'password' => '']; @endphp
<div x-data="{
    open: {{ $errors->hasAny(['nama_lengkap','gelar','email','no_telp','rayon_id','jabatan','password']) ? 'true' : 'false' }},
    f: @js(array_merge($kosong, old() ? collect(old())->only(array_keys($kosong))->all() : [])),
    baru() { this.f = @js($kosong); this.open = true },
    ubah(p) { this.f = Object.assign({}, p, { password: '' }); this.open = true },
    urlUbah() { return '{{ url('/admin/pembimbing') }}/' + this.f.id }
}">
    <div class="grid gap-3 md:grid-cols-[1fr_auto_auto]">
        <form method="GET" class="contents">
            <div class="relative"><x-icon name="search" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau email..." class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-4 outline-none focus:border-brand-500"></div>
            <select name="rayon" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none">
                <option value="">Semua rayon</option>
                @foreach ($rayons as $r)<option value="{{ $r->id }}" @selected($rayonId == $r->id)>{{ $r->nama }}</option>@endforeach
            </select>
        </form>
        <button type="button" @click="baru()" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-600"><x-icon name="plus" class="h-4 w-4" /> Tambah Pembimbing</button>
    </div>

    <div class="mt-4 rounded-2xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                <tr><th class="px-6 py-4 font-medium">Nama</th><th class="px-3 py-4 font-medium">Email (login)</th><th class="px-3 py-4 font-medium">Rayon</th><th class="px-3 py-4 font-medium">Jabatan</th><th class="px-3 py-4 font-medium">Catatan</th><th class="px-3 py-4 text-center font-medium">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($pembimbings as $p)
                <tr class="hover:bg-slate-50/60">
                    <td class="px-6 py-4"><div class="font-semibold">{{ $p->nama_lengkap }}{{ $p->gelar ? ' ' . $p->gelar : '' }}</div><div class="text-xs text-slate-400">{{ $p->no_telp }}</div></td>
                    <td class="px-3 py-4 text-slate-500">{{ $p->user->email }}</td>
                    <td class="px-3 py-4">{{ $p->rayon->nama }}</td>
                    <td class="px-3 py-4 text-slate-500">{{ $p->jabatan }}</td>
                    <td class="px-3 py-4">{{ $p->catatans_count }}</td>
                    <td class="px-3 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <button type="button" @click="ubah(@js(['id' => $p->id, 'nama_lengkap' => $p->nama_lengkap, 'gelar' => $p->gelar ?? '', 'email' => $p->user->email, 'no_telp' => $p->no_telp ?? '', 'rayon_id' => $p->rayon_id, 'jabatan' => $p->jabatan]))" class="rounded-lg border border-slate-200 p-2 text-slate-500 hover:bg-slate-50" title="Ubah / reset password"><x-icon name="edit" class="h-4 w-4" /></button>
                            <form method="POST" action="{{ route('admin.pembimbing.destroy', $p) }}" onsubmit="return confirm(@js('HAPUS PERMANEN akun ' . $p->nama_lengkap . '? ' . $p->catatans_count . ' catatan yang ia tulis ikut terhapus. Tidak bisa dibatalkan.'))">
                                @csrf @method('DELETE')
                                <button class="rounded-lg border border-red-200 p-2 text-red-500 hover:bg-red-50" title="Hapus"><x-icon name="trash" class="h-4 w-4" /></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">Belum ada pembimbing.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-3">{{ $pembimbings->links() }}</div>
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/40 p-4" @keydown.escape.window="open = false">
        <form method="POST" :action="f.id ? urlUbah() : '{{ route('admin.pembimbing.store') }}'" @click.outside="open = false" class="w-full max-w-lg space-y-4 rounded-2xl bg-white p-6">
            @csrf
            <template x-if="f.id"><input type="hidden" name="_method" value="PUT"></template>
            <h3 class="text-lg font-semibold" x-text="f.id ? 'Ubah Pembimbing' : 'Tambah Pembimbing'"></h3>
            <div class="grid gap-4 sm:grid-cols-[1fr_120px]">
                <div><label class="mb-1.5 block text-sm text-slate-500">Nama lengkap</label><input type="text" name="nama_lengkap" x-model="f.nama_lengkap" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
                <div><label class="mb-1.5 block text-sm text-slate-500">Gelar</label><input type="text" name="gelar" x-model="f.gelar" placeholder="S.Kom" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
            </div>
            <div><label class="mb-1.5 block text-sm text-slate-500">Email (untuk login)</label><input type="email" name="email" x-model="f.email" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
            <div><label class="mb-1.5 block text-sm text-slate-500">No. telepon</label><input type="text" name="no_telp" x-model="f.no_telp" placeholder="0812 7834 2190" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="mb-1.5 block text-sm text-slate-500">Rayon</label>
                    <select name="rayon_id" x-model="f.rayon_id" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">@foreach ($rayons as $r)<option value="{{ $r->id }}">{{ $r->nama }}</option>@endforeach</select></div>
                <div><label class="mb-1.5 block text-sm text-slate-500">Jabatan</label>
                    <select name="jabatan" x-model="f.jabatan" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">@foreach ($jabatans as $j)<option value="{{ $j }}">{{ $j }}</option>@endforeach</select></div>
            </div>
            <div><label class="mb-1.5 block text-sm text-slate-500"><span x-text="f.id ? 'Password baru (kosongkan jika tidak diganti)' : 'Password awal (min. 6 karakter)'"></span></label>
                <input type="text" name="password" x-model="f.password" :required="!f.id" minlength="6" autocomplete="off" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="open = false" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm">Batal</button>
                <button class="rounded-xl bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
