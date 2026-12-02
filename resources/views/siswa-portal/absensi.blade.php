@extends('layouts.app')
@section('title', 'Absensi & Rekapan')
@section('subtitle', 'Riwayat kehadiran kamu sendiri')

@section('content')
<form method="GET" class="flex flex-wrap items-end gap-3">
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Rentang tanggal</label>
        <div class="flex items-center gap-2 rounded-xl border border-brand-500 bg-brand-50 px-3 py-2.5 text-brand-600">
            <input type="date" name="dari" value="{{ $dari->toDateString() }}" onchange="this.form.submit()" class="bg-transparent outline-none">
            <span>–</span>
            <input type="date" name="sampai" value="{{ $sampai->toDateString() }}" onchange="this.form.submit()" class="bg-transparent outline-none">
        </div>
    </div>
</form>

<div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-6">
    @foreach ([['hadir', 'Hadir', 'bg-emerald-50 text-emerald-700'], ['sakit', 'Sakit', 'bg-violet-50 text-violet-600'], ['izin', 'Izin', 'bg-blue-50 text-blue-600'], ['alpa', 'Alpa', 'bg-red-50 text-red-500'], ['terlambat', 'Terlambat', 'bg-amber-50 text-amber-600']] as [$k, $l, $w])
        <div class="flex items-center justify-between rounded-2xl px-5 py-5 {{ $w }}"><span class="text-sm">{{ $l }}</span><span class="text-3xl font-bold">{{ $hitung[$k] ?? 0 }}</span></div>
    @endforeach
    <div class="flex items-center justify-between rounded-2xl bg-slate-800 px-5 py-5 text-white"><span class="text-sm text-slate-300">Kehadiran</span><span class="text-3xl font-bold">{{ $persen }}%</span></div>
</div>

<div class="mt-4 rounded-2xl border border-slate-200 bg-white">
    <div class="px-6 py-5"><h3 class="text-lg font-semibold">Riwayat Absensi</h3><p class="text-sm text-slate-400">{{ $totalHari }} hari tercatat pada rentang ini</p></div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                <tr><th class="px-6 py-4 font-medium">Tanggal</th><th class="px-3 py-4 font-medium">Status</th><th class="px-3 py-4 font-medium">Jam masuk</th><th class="px-3 py-4 font-medium">Terlambat</th><th class="px-3 py-4 font-medium">Keterangan</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($riwayat as $r)
                <tr>
                    <td class="px-6 py-4 font-medium">{{ $r->tanggal->translatedFormat('l, d M Y') }}</td>
                    <td class="px-3 py-4"><x-badge :status="$r->status" /></td>
                    <td class="px-3 py-4 text-slate-500">{{ $r->jam_masuk ? str_replace(':', '.', substr($r->jam_masuk, 0, 5)) : '—' }}</td>
                    <td class="px-3 py-4 text-slate-500">{{ $r->menit_terlambat ? $r->menit_terlambat . ' menit' : '—' }}</td>
                    <td class="px-3 py-4 text-slate-500">{{ $r->keterangan ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-14 text-center text-slate-400">Belum ada riwayat pada rentang ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-6 py-4 text-sm text-slate-400">
        <span>Menampilkan {{ $riwayat->firstItem() ?? 0 }}–{{ $riwayat->lastItem() ?? 0 }} dari {{ $riwayat->total() }}</span><div>{{ $riwayat->links() }}</div>
    </div>
</div>
@endsection
