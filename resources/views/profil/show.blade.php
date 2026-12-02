@extends('layouts.app')
@section('title', 'Profil')
@section('subtitle', 'Kelola informasi akun dan preferensi pembimbing')

@section('content')
<div x-data="{ edit: {{ $errors->any() ? 'true' : 'false' }} }">

    {{-- Banner profil --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="h-24 bg-gradient-to-r from-brand-500 to-orange-300"></div>
        <div class="flex flex-wrap items-center justify-between gap-4 px-8 py-5">
            <div class="flex items-center gap-5">
                <div class="-mt-14 flex h-24 w-24 items-center justify-center rounded-full border-4 border-white bg-brand-50 text-3xl font-semibold text-brand-600">{{ $pembimbing->inisial }}</div>
                <div>
                    <div class="flex items-center gap-3">
                        <h2 class="text-2xl font-semibold">{{ $pembimbing->nama_lengkap }}{{ $pembimbing->gelar ? ' ' . $pembimbing->gelar : '' }}</h2>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">● Aktif</span>
                    </div>
                    <p class="text-sm text-slate-500">{{ $pembimbing->jabatan }} {{ str_replace('Rayon ', '', $pembimbing->rayon->nama) }} • {{ config('rayonhub.sekolah') }}</p>
                    <p class="text-xs text-slate-400">{{ $pembimbing->user->email }}</p>
                </div>
            </div>
            <button type="button" @click="edit = true; $nextTick(() => $refs.nama.focus())" class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-600">
                <x-icon name="edit" class="h-4 w-4" /> Edit Profil</button>
        </div>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-[1fr_380px]">
        <form method="POST" action="{{ route('profil.update') }}" class="rounded-2xl border border-slate-200 bg-white p-6">
            @csrf @method('PUT')
            <fieldset :disabled="!edit" class="space-y-5">
                <div class="flex items-start justify-between">
                    <div><h3 class="text-lg font-semibold">Informasi Pribadi</h3><p class="text-sm text-slate-400">Perbarui data yang tampil pada akun Rayon Hub.</p></div>
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Data terverifikasi</span>
                </div>

                <div class="grid gap-4 sm:grid-cols-[1fr_180px]">
                    <div><label class="mb-1.5 block text-sm text-slate-500">Nama lengkap</label>
                        <input x-ref="nama" type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pembimbing->nama_lengkap) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500 disabled:bg-slate-50"></div>
                    <div><label class="mb-1.5 block text-sm text-slate-500">Gelar</label>
                        <input type="text" name="gelar" value="{{ old('gelar', $pembimbing->gelar) }}" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500 disabled:bg-slate-50"></div>
                </div>

                <div><label class="mb-1.5 block text-sm text-slate-500">Alamat email</label>
                    <div class="relative"><x-icon name="mail" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                        <input type="email" name="email" value="{{ old('email', $pembimbing->user->email) }}" required class="w-full rounded-xl border border-slate-200 py-3 pl-12 pr-4 outline-none focus:border-brand-500 disabled:bg-slate-50"></div></div>

                <div><label class="mb-1.5 block text-sm text-slate-500">Nomor telepon</label>
                    <div class="relative"><x-icon name="phone" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                        <input type="text" name="no_telp" value="{{ old('no_telp', $pembimbing->no_telp) }}" placeholder="0812 3456 7890" class="w-full rounded-xl border border-slate-200 py-3 pl-12 pr-4 outline-none focus:border-brand-500 disabled:bg-slate-50"></div></div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1.5 block text-sm text-slate-500">Rayon</label>
                        <select name="rayon_id" class="w-full rounded-xl border border-brand-500 bg-brand-50 px-4 py-3 text-brand-600 outline-none disabled:border-slate-200 disabled:bg-slate-50 disabled:text-slate-500">
                            @foreach ($rayons as $r)<option value="{{ $r->id }}" @selected(old('rayon_id', $pembimbing->rayon_id) == $r->id)>{{ $r->nama }}</option>@endforeach
                        </select></div>
                    <div><label class="mb-1.5 block text-sm text-slate-500">Jabatan</label>
                        <select name="jabatan" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none disabled:bg-slate-50">
                            @foreach ($jabatans as $j)<option value="{{ $j }}" @selected(old('jabatan', $pembimbing->jabatan) === $j)>{{ $j }}</option>@endforeach
                        </select></div>
                </div>

                <div class="flex items-center gap-2 rounded-xl bg-blue-50 px-4 py-3 text-sm text-blue-800">
                    <x-icon name="info" class="h-4 w-4 shrink-0" /> Untuk mengubah password, silakan hubungi Admin Rayon.
                </div>
            </fieldset>

            <div class="mt-5 flex justify-end gap-3" x-show="edit" x-cloak>
                <a href="{{ route('profil.show') }}" class="rounded-xl border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batalkan</a>
                <button class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-6 py-3 text-sm font-semibold text-white hover:bg-brand-600"><x-icon name="save" class="h-4 w-4" /> Simpan Perubahan</button>
            </div>
        </form>

        <div class="h-fit rounded-2xl border border-slate-200 bg-white p-6">
            <h3 class="text-lg font-semibold">Informasi Rayon</h3>
            <p class="text-sm text-slate-400">Tanggung jawab tahun ajaran ini</p>
            <div class="mt-4 flex items-center gap-4 rounded-xl bg-brand-50 p-4">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-500 text-white"><x-icon name="building" /></span>
                <div><div class="font-medium">{{ $pembimbing->rayon->nama }}</div><div class="text-xs text-slate-500">{{ config('rayonhub.sekolah') }}</div></div>
            </div>
            <div class="mt-3 rounded-xl bg-slate-50 p-4"><div class="text-3xl font-bold text-brand-500">{{ $jumlahSiswa }}</div><div class="text-xs text-slate-400">Jumlah siswa</div></div>
        </div>
    </div>
</div>
@endsection
