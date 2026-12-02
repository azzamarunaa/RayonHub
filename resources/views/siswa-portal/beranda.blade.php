@extends('layouts.app')
@section('title', 'Beranda')
@section('subtitle', 'Ringkasan kehadiran dan aktivitas kamu bulan ini')

@section('content')
<div class="mb-5">
    <h2 class="text-xl font-semibold">Halo, {{ $siswa->nama }} 👋</h2>
    <p class="text-sm text-slate-500">{{ now()->translatedFormat('l, d F Y') }} • {{ $siswa->kelas }} • NIS {{ $siswa->nis }}</p>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="text-sm text-slate-500">Kehadiran bulan ini</div>
        <div class="mt-3 text-4xl font-semibold text-emerald-600">{{ $persen }}%</div>
        <div class="mt-1 text-xs text-slate-400">{{ now()->translatedFormat('F Y') }}</div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="text-sm text-slate-500">Hadir</div>
        <div class="mt-3 text-4xl font-semibold">{{ $hitung['hadir'] ?? 0 }}</div>
        <div class="mt-1 text-xs text-slate-400">{{ ($hitung['sakit'] ?? 0) }} sakit • {{ ($hitung['izin'] ?? 0) }} izin • {{ ($hitung['alpa'] ?? 0) }} alpa</div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="text-sm text-slate-500">Terlambat</div>
        <div class="mt-3 text-4xl font-semibold text-amber-600">{{ $hitung['terlambat'] ?? 0 }}</div>
        <div class="mt-1 text-xs text-slate-400">Total {{ $menitTerlambat }} menit</div>
    </div>
    <a href="{{ route('siswa.catatan') }}" class="rounded-2xl border bg-white p-5 {{ $catatanBaru ? 'border-brand-500' : 'border-slate-200' }}">
        <div class="text-sm text-slate-500">Catatan baru</div>
        <div class="mt-3 text-4xl font-semibold {{ $catatanBaru ? 'text-brand-600' : '' }}">{{ $catatanBaru }}</div>
        <div class="mt-1 text-xs text-slate-400">dari pembimbing</div>
    </a>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h3 class="text-lg font-semibold">Absensi hari ini</h3>
        @if ($hariIni)
            <div class="mt-4 flex items-center gap-4">
                <x-badge :status="$hariIni->status" />
                <span class="text-sm text-slate-500">
                    @if ($hariIni->jam_masuk)Masuk {{ str_replace(':', '.', substr($hariIni->jam_masuk, 0, 5)) }}@if ($hariIni->menit_terlambat) • terlambat {{ $hariIni->menit_terlambat }} menit @endif
                    @else {{ $hariIni->keterangan ?: '—' }} @endif
                </span>
            </div>
        @else
            <p class="mt-4 text-sm text-slate-400">Absensi hari ini belum dicatat oleh pembimbing.</p>
        @endif

        <h3 class="mt-8 text-lg font-semibold">Piket berikutnya</h3>
        @if ($piketBerikut)
            <div class="mt-4 rounded-xl bg-brand-50 p-4">
                <div class="font-semibold">{{ $piketBerikut->tanggal->translatedFormat('l, d F Y') }}</div>
                <div class="text-sm text-slate-600">Area: {{ $piketBerikut->area->nama }}</div>
            </div>
        @else
            <p class="mt-4 text-sm text-slate-400">Belum ada jadwal piket mendatang.</p>
        @endif
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between"><h3 class="text-lg font-semibold">Catatan terbaru</h3><a href="{{ route('siswa.catatan') }}" class="text-sm font-semibold text-brand-600">Lihat semua</a></div>
        <div class="mt-3 divide-y divide-slate-100">
            @forelse ($catatanTerbaru as $c)
                <a href="{{ route('siswa.catatan.show', $c) }}" class="flex items-start justify-between gap-3 py-3 hover:bg-slate-50">
                    <div class="min-w-0"><div class="truncate font-semibold">{{ $c->judul }}</div><div class="text-xs text-slate-400">{{ $c->pembimbing->nama_lengkap }} • {{ $c->tanggal->translatedFormat('d M Y') }}</div></div>
                    <x-badge :status="$c->status" />
                </a>
            @empty
                <p class="py-8 text-center text-sm text-slate-400">Belum ada catatan dari pembimbing.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
