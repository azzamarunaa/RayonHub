@extends('layouts.app')
@section('title', 'Catatan Pembimbing')
@section('subtitle', 'Arahan dan perkembangan dari pembimbing untuk kamu')

@section('content')
<form method="GET" class="flex flex-wrap items-center justify-between gap-3">
    <div class="text-sm text-slate-500">{{ $belumDibaca }} catatan belum dibaca</div>
    <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none">
        <option value="">Semua catatan</option>
        <option value="terkirim" @selected($filter === 'terkirim')>Belum dibaca</option>
        <option value="dibaca" @selected($filter === 'dibaca')>Sudah dibaca</option>
    </select>
</form>

<div class="mt-4 rounded-2xl border border-slate-200 bg-white">
    <div class="divide-y divide-slate-100">
        @forelse ($daftar as $c)
            <a href="{{ route('siswa.catatan.show', $c) }}" class="flex gap-4 px-6 py-5 hover:bg-slate-50">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $c->status === 'terkirim' ? 'bg-brand-50 text-brand-500' : 'bg-slate-50 text-slate-400' }}"><x-icon name="note" /></span>
                <div class="min-w-0 flex-1">
                    <div class="flex items-start justify-between gap-3"><div class="font-semibold {{ $c->status === 'terkirim' ? '' : 'text-slate-600' }}">{{ $c->judul }}</div><x-badge :status="$c->status" /></div>
                    <div class="mt-0.5 text-xs text-brand-600">{{ $c->pembimbing->nama_lengkap }} • {{ $c->tanggal->translatedFormat('d M Y') }}</div>
                    <p class="mt-1.5 line-clamp-2 text-sm text-slate-500">{{ $c->isi }}</p>
                </div>
            </a>
        @empty
            <p class="px-6 py-16 text-center text-slate-400">Belum ada catatan dari pembimbing.</p>
        @endforelse
    </div>
    <div class="flex items-center justify-between border-t border-slate-100 px-6 py-4 text-sm text-slate-400">
        <span>{{ $daftar->total() }} catatan</span><div>{{ $daftar->links() }}</div>
    </div>
</div>
@endsection
