@extends('layouts.app')
@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas ' . $rayon->nama . ' hari ini')

@section('content')
@php $maks = max(1, $grafik->max(fn ($g) => max($g['hadir'], $g['terlambat']))); @endphp

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="text-xl font-semibold">{{ $sapaan }}, {{ $pembimbing->nama_lengkap }} 👋</h2>
        <p class="text-sm text-slate-500">
            {{ now()->translatedFormat('l, d F Y') }}
            @if ($terakhirDiperbarui) • Kehadiran terakhir diperbarui {{ $terakhirDiperbarui->format('H.i') }} WIB @endif
        </p>
    </div>
    <a href="{{ route('dashboard.laporan') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold hover:bg-slate-50">
        <x-icon name="download" class="h-4 w-4" /> Unduh laporan
    </a>
</div>

{{-- Kartu ringkasan --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between text-sm text-slate-500">Total Siswa
            <span class="rounded-xl bg-brand-50 p-2.5 text-brand-500"><x-icon name="users" /></span></div>
        <div class="mt-3 flex items-end justify-between"><span class="text-4xl font-semibold">{{ $totalSiswa }}</span><span class="text-xs font-medium text-brand-500">Rayon aktif</span></div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between text-sm text-slate-500">Hadir
            <span class="rounded-xl bg-emerald-50 p-2.5 text-emerald-600"><x-icon name="user-check" /></span></div>
        <div class="mt-3 flex items-end justify-between"><span class="text-4xl font-semibold">{{ $hadir }}</span><span class="text-xs font-medium text-emerald-600">{{ str_replace('.', ',', $persenHadir) }}%</span></div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between text-sm text-slate-500">Tidak Hadir
            <span class="rounded-xl bg-red-50 p-2.5 text-red-500"><x-icon name="user-x" /></span></div>
        <div class="mt-3 flex items-end justify-between"><span class="text-4xl font-semibold">{{ $tidakHadir }}</span>
            <span class="text-xs font-medium text-red-500">{{ $izin }} izin • {{ $sakit }} sakit{{ $alpa ? ' • ' . $alpa . ' alpa' : '' }}</span></div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between text-sm text-slate-500">Terlambat
            <span class="rounded-xl bg-amber-50 p-2.5 text-amber-500"><x-icon name="clock" /></span></div>
        <div class="mt-3 flex items-end justify-between"><span class="text-4xl font-semibold">{{ $terlambat }}</span>
            <span class="text-xs font-medium text-amber-600">
                @if ($selisihTerlambat < 0) Turun {{ abs($selisihTerlambat) }} siswa
                @elseif ($selisihTerlambat > 0) Naik {{ $selisihTerlambat }} siswa
                @else Sama seperti kemarin @endif
            </span></div>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-[1fr_380px]">
    {{-- Grafik absensi --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-lg font-semibold">Grafik Absensi</h3>
                <p class="text-sm text-slate-400">Kehadiran 6 hari ({{ $minggu === 'ini' ? 'minggu ini' : 'minggu lalu' }})</p>
            </div>
            <form method="GET">
                <select name="minggu" onchange="this.form.submit()" class="rounded-lg border border-slate-200 px-3 py-1.5 text-sm">
                    <option value="ini" @selected($minggu === 'ini')>Minggu ini</option>
                    <option value="lalu" @selected($minggu === 'lalu')>Minggu lalu</option>
                </select>
            </form>
        </div>
        <div class="mt-3 flex gap-4 text-xs text-slate-500">
            <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-brand-500"></span>Hadir</span>
            <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-amber-400"></span>Terlambat</span>
        </div>
        <div class="mt-4 flex h-64 items-end justify-around gap-2 border-b border-slate-200 pb-0">
            @foreach ($grafik as $g)
                <div class="flex h-full flex-1 flex-col items-center justify-end">
                    <div class="flex h-full w-full items-end justify-center gap-1.5">
                        <div class="w-6 rounded-t-md bg-brand-500" style="height: {{ $g['hadir'] / $maks * 100 }}%" title="Hadir: {{ $g['hadir'] }}"></div>
                        <div class="w-4 rounded-t-md bg-amber-400" style="height: {{ $g['terlambat'] / $maks * 100 }}%" title="Terlambat: {{ $g['terlambat'] }}"></div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-2 flex justify-around text-xs text-slate-500">
            @foreach ($grafik as $g)<span class="flex-1 text-center">{{ $g['label'] }}</span>@endforeach
        </div>
    </div>

    {{-- Siswa terlambat --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <div class="flex items-start justify-between">
            <div><h3 class="text-lg font-semibold">Siswa Terlambat</h3><p class="text-sm text-slate-400">Perlu tindak lanjut hari ini</p></div>
            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">{{ $siswaTerlambat->count() }} siswa</span>
        </div>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($siswaTerlambat->take(4) as $a)
                <div class="flex items-center gap-3 py-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-amber-50 text-sm font-medium text-amber-700">{{ $a->siswa->inisial }}</div>
                    <div class="min-w-0 flex-1">
                        <div class="truncate font-semibold">{{ $a->siswa->nama }}</div>
                        <div class="text-xs text-slate-400">{{ $a->siswa->kelas }} • Masuk {{ str_replace(':', '.', substr($a->jam_masuk, 0, 5)) }}</div>
                    </div>
                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">{{ $a->menit_terlambat }} menit</span>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-slate-400">Tidak ada siswa terlambat hari ini 🎉</p>
            @endforelse
        </div>
        <a href="{{ route('ketepatan.index') }}" class="mt-3 block rounded-xl bg-brand-50 py-3 text-center text-sm font-semibold text-brand-600 hover:bg-brand-100">Lihat semua keterlambatan</a>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-[1fr_380px]">
    {{-- Aktivitas terbaru --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h3 class="text-lg font-semibold">Aktivitas Terbaru</h3>
        <p class="text-sm text-slate-400">Pembaruan dari rayon Anda</p>
        <div class="mt-4 space-y-4">
            @forelse ($aktivitas as $a)
                @php
                    $gaya = ['absensi' => ['check-circle', 'bg-emerald-50 text-emerald-600'], 'catatan' => ['edit', 'bg-blue-50 text-blue-600'], 'piket' => ['calendar-check', 'bg-violet-50 text-violet-600']][$a->jenis];
                @endphp
                <div class="flex items-center gap-3">
                    <span class="rounded-xl p-2.5 {{ $gaya[1] }}"><x-icon :name="$gaya[0]" class="h-5 w-5" /></span>
                    <div><div class="text-sm font-medium">{{ $a->deskripsi }}</div><div class="text-xs text-slate-400">{{ $a->waktu }}</div></div>
                </div>
            @empty
                <p class="py-6 text-sm text-slate-400">Belum ada aktivitas.</p>
            @endforelse
        </div>
    </div>

    {{-- Aksi cepat --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h3 class="text-lg font-semibold">Aksi Cepat</h3>
        <p class="text-sm text-slate-400">Pilih pekerjaan yang ingin dilakukan</p>
        <div class="mt-4 grid grid-cols-2 gap-3">
            @foreach ([
                ['absensi-siswa.index', 'Isi Absensi', 'clipboard-check', true],
                ['catatan.index', 'Tambah Catatan', 'edit', false],
                ['absensi-piket.index', 'Atur Piket', 'calendar-check', false],
                ['rekapan.index', 'Lihat Rekapan', 'table', false],
            ] as [$rute, $label, $ikon, $utama])
                <a href="{{ route($rute) }}" class="flex h-24 flex-col justify-between rounded-2xl border p-4 text-sm font-semibold transition hover:border-brand-500 {{ $utama ? 'border-brand-500 bg-brand-50 text-brand-600' : 'border-slate-200 bg-slate-50 text-slate-600' }}">
                    <x-icon :name="$ikon" /> {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
