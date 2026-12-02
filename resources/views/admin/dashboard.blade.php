@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan seluruh data RayonHub')

@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([
        ['Rayon', $stat['rayon'], 'building'],
        ['Pembimbing', $stat['pembimbing'], 'user-check'],
        ['Siswa aktif', $stat['siswa'], 'users'],
        ['Siswa nonaktif', $stat['siswa_nonaktif'], 'user-x'],
        ['Absensi hari ini', $stat['absensi_hari_ini'], 'calendar-check'],
        ['Catatan dibuat', $stat['catatan'], 'note'],
        ['Siswa belum ganti password', $stat['belum_ganti'], 'lock'],
    ] as [$label, $nilai, $ikon])
        <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><x-icon :name="$ikon" class="h-6 w-6" /></div>
            <div><div class="text-2xl font-semibold">{{ $nilai }}</div><div class="text-sm text-slate-500">{{ $label }}</div></div>
        </div>
    @endforeach
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-100 px-6 py-4 font-semibold">Per rayon</div>
        <div class="divide-y divide-slate-100">
            @forelse ($rayons as $r)
                <div class="flex items-center justify-between px-6 py-4 text-sm">
                    <div><div class="font-semibold">{{ $r->nama }}</div><div class="text-xs text-slate-400">TA {{ $r->tahun_ajaran }}</div></div>
                    <div class="text-right text-slate-500">{{ $r->pembimbings_count }} pembimbing · {{ $r->siswa_aktif }} siswa</div>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-sm text-slate-400">Belum ada rayon.</div>
            @endforelse
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-100 px-6 py-4 font-semibold">Aktivitas terbaru</div>
        <div class="divide-y divide-slate-100">
            @forelse ($aktivitas as $a)
                <div class="px-6 py-4 text-sm">
                    <div>{{ $a->deskripsi }}</div>
                    <div class="text-xs text-slate-400">{{ $a->rayon?->nama }} · {{ $a->waktu }}</div>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-sm text-slate-400">Belum ada aktivitas.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
