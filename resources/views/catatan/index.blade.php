@extends('layouts.app')
@section('title', 'Catatan Pembimbing')
@section('subtitle', 'Kirim arahan dan dokumentasikan perkembangan siswa')

@section('content')
<div class="grid gap-5 xl:grid-cols-[440px_1fr]">

    {{-- Form catatan baru --}}
    <div class="space-y-4">
        <form method="POST" action="{{ route('catatan.store') }}" class="rounded-2xl border border-slate-200 bg-white p-6"
              x-data="{ isi: @js(old('isi', '')) }">
            @csrf
            <h3 class="text-lg font-semibold">Buat Catatan Baru</h3>
            <p class="mb-5 text-sm text-slate-400">Catatan dikirim ke siswa dan tersimpan di riwayat.</p>

            <label class="mb-1.5 block text-sm text-slate-500">Pilih siswa</label>
            <select name="siswa_id" required class="mb-4 w-full rounded-xl border border-brand-500 bg-brand-50 px-4 py-3 text-brand-600 outline-none">
                <option value="">Pilih siswa</option>
                @foreach ($siswas as $s)<option value="{{ $s->id }}" @selected(old('siswa_id') == $s->id)>{{ $s->nama }} — {{ $s->kelas }}</option>@endforeach
            </select>

            <label class="mb-1.5 block text-sm text-slate-500">Judul catatan</label>
            <input type="text" name="judul" value="{{ old('judul') }}" maxlength="150" required placeholder="Contoh: Evaluasi kedisiplinan pagi"
                   class="mb-4 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">

            <label class="mb-1.5 block text-sm text-slate-500">Isi catatan</label>
            <div class="mb-4 rounded-xl border border-slate-200 focus-within:border-brand-500">
                <textarea name="isi" rows="7" maxlength="500" x-model="isi" placeholder="Tulis arahan atau perkembangan siswa..." class="w-full resize-none rounded-xl p-4 outline-none"></textarea>
                <div class="px-4 pb-3 text-right text-xs" :class="isi.length >= 500 ? 'text-red-500' : 'text-slate-400'"><span x-text="isi.length"></span>/500</div>
            </div>

            <label class="mb-1.5 block text-sm text-slate-500">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', today()->toDateString()) }}" required class="mb-4 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">

            <label class="mb-5 flex cursor-pointer items-start gap-3 rounded-xl bg-blue-50 px-4 py-3">
                <input type="checkbox" name="kirim_notifikasi" value="1" @checked(old('kirim_notifikasi', true)) class="mt-0.5 h-5 w-5 rounded border-blue-300 text-blue-600">
                <span><span class="block text-sm font-semibold">Kirim notifikasi ke siswa</span><span class="text-xs text-slate-500">Siswa akan menerima pemberitahuan di aplikasi.</span></span>
            </label>

            <div class="flex justify-end gap-3">
                <button name="aksi" value="draf" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50"><x-icon name="file" class="h-4 w-4" /> Simpan Draf</button>
                <button name="aksi" value="kirim" class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-600"><x-icon name="send" class="h-4 w-4" /> Kirim Catatan</button>
            </div>
        </form>

        <div class="flex items-start gap-3 rounded-2xl bg-amber-50 px-5 py-4 text-sm text-amber-800">
            <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0" /> Gunakan bahasa yang objektif, spesifik, dan berorientasi pada perbaikan siswa.
        </div>
    </div>

    {{-- Riwayat --}}
    <div class="rounded-2xl border border-slate-200 bg-white">
        <div class="px-6 pt-6">
            <h3 class="text-lg font-semibold">Riwayat Catatan</h3>
            <p class="text-sm text-slate-400">{{ $jumlahBulanIni }} catatan pada {{ now()->translatedFormat('F Y') }}</p>
        </div>
        <form method="GET" class="grid gap-3 border-b border-slate-100 p-6 md:grid-cols-[1fr_auto_auto]">
            <div class="relative"><x-icon name="search" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul atau siswa..." class="w-full rounded-xl border border-slate-200 py-3 pl-12 pr-4 outline-none focus:border-brand-500"></div>
            <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-4 py-3 outline-none">
                <option value="">Semua status</option>
                @foreach (['draf' => 'Draf', 'terkirim' => 'Terkirim', 'dibaca' => 'Dibaca'] as $v => $l)<option value="{{ $v }}" @selected($status === $v)>{{ $l }}</option>@endforeach
            </select>
            <select name="urut" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-4 py-3 outline-none">
                <option value="terbaru" @selected($urut === 'desc')>Terbaru</option>
                <option value="terlama" @selected($urut === 'asc')>Terlama</option>
            </select>
        </form>

        <div class="divide-y divide-slate-100">
            @forelse ($riwayat as $c)
                <div class="flex gap-4 px-6 py-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $loop->first && $riwayat->currentPage() === 1 ? 'bg-brand-50 text-brand-500' : 'bg-slate-50 text-slate-400' }}"><x-icon name="note" /></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <div class="font-semibold">{{ $c->judul }}</div>
                            <x-badge :status="$c->status" />
                        </div>
                        <div class="mt-0.5 text-xs text-brand-600">{{ $c->siswa->nama }} • {{ $c->tanggal->translatedFormat('d M Y') }}{{ $c->dikirim_pada ? ', ' . $c->dikirim_pada->format('H.i') : '' }}</div>
                        <p class="mt-1.5 line-clamp-2 text-sm text-slate-500">{{ $c->isi ?: '(belum ada isi)' }}</p>
                        <div class="mt-2 flex gap-4 text-xs font-semibold">
                            @if ($c->status === 'draf')
                                <form method="POST" action="{{ route('catatan.kirim', $c) }}">@csrf<button class="inline-flex items-center gap-1 text-brand-600 hover:underline"><x-icon name="send" class="h-3.5 w-3.5" /> Kirim sekarang</button></form>
                            @endif
                            <form method="POST" action="{{ route('catatan.destroy', $c) }}" onsubmit="return confirm('Hapus catatan ini?')">@csrf @method('DELETE')
                                <button class="inline-flex items-center gap-1 text-red-500 hover:underline"><x-icon name="trash" class="h-3.5 w-3.5" /> Hapus</button></form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="px-6 py-16 text-center text-slate-400">Belum ada catatan.</p>
            @endforelse
        </div>
        <div class="flex items-center justify-between border-t border-slate-100 px-6 py-4 text-sm text-slate-400">
            <span>{{ $riwayat->total() }} catatan</span><div>{{ $riwayat->links() }}</div>
        </div>
    </div>
</div>
@endsection
