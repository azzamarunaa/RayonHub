@extends('layouts.app')
@section('title', 'Ketepatan Waktu')
@section('subtitle', 'Pantau kedisiplinan waktu kedatanganmu')

@section('content')
<form method="GET" class="flex flex-wrap items-end gap-3">
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Periode</label>
        <select name="periode" onchange="this.form.submit()" class="rounded-xl border border-brand-500 bg-brand-50 px-4 py-3 text-brand-600 outline-none">
            @foreach ($opsiPeriode as $v => $l)<option value="{{ $v }}" @selected($periode === $v)>{{ $l }}</option>@endforeach
        </select>
    </div>
</form>

<div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><div class="text-sm text-slate-500">Ketepatan waktu</div><div class="mt-2 text-3xl font-semibold text-emerald-600">{{ str_replace('.', ',', $persen) }}%</div></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><div class="text-sm text-slate-500">Tepat waktu</div><div class="mt-2 text-3xl font-semibold">{{ $tepat }} <span class="text-lg">hari</span></div><div class="text-xs text-slate-400">dari {{ $masuk }} hari masuk</div></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><div class="text-sm text-slate-500">Jumlah terlambat</div><div class="mt-2 text-3xl font-semibold text-amber-600">{{ $jumlahTelat }}</div></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><div class="text-sm text-slate-500">Total menit terlambat</div><div class="mt-2 text-3xl font-semibold">{{ $totalMenit }} <span class="text-lg">mnt</span></div></div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h3 class="text-lg font-semibold">Tren per minggu</h3>
        <p class="text-sm text-slate-400">Persentase tepat waktu • {{ $labelPeriode }}</p>
        @if ($tren->isEmpty())
            <p class="py-16 text-center text-sm text-slate-400">Belum ada data kehadiran pada periode ini.</p>
        @else
            <div class="mt-4 flex h-56 items-end justify-around border-b border-l border-slate-200">
                @foreach ($tren as $t)
                    <div class="flex h-full w-full flex-col items-center justify-end">
                        <span class="mb-1 text-xs font-semibold text-brand-500">{{ $t['persen'] }}%</span>
                        <div class="w-12 rounded-t-md bg-brand-500" style="height: calc({{ $t['persen'] }}% - 2.5rem)"></div>
                        <span class="mt-1 h-5 text-[11px] text-slate-400">{{ $t['label'] }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h3 class="text-lg font-semibold">Riwayat keterlambatan</h3>
        <p class="text-sm text-slate-400">{{ $labelPeriode }}</p>
        <div class="mt-3 divide-y divide-slate-100">
            @forelse ($riwayatTelat as $r)
                <div class="flex items-center justify-between py-3">
                    <div><div class="font-medium">{{ $r->tanggal->translatedFormat('l, d M Y') }}</div><div class="text-xs text-slate-400">Masuk {{ str_replace(':', '.', substr($r->jam_masuk, 0, 5)) }}</div></div>
                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">{{ $r->menit_terlambat }} menit</span>
                </div>
            @empty
                <p class="py-12 text-center text-sm text-slate-400">Tidak ada keterlambatan. Pertahankan! 🎉</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
