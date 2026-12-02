@extends('layouts.app')
@section('title', 'Jadwal Piket')
@section('subtitle', 'Jadwal dan riwayat piket kamu')

@section('content')
<div class="grid gap-4 sm:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><div class="text-sm text-slate-500">Terjadwal</div><div class="mt-2 text-3xl font-semibold">{{ $ringkasan['terjadwal'] ?? 0 }}</div></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><div class="text-sm text-slate-500">Sudah hadir</div><div class="mt-2 text-3xl font-semibold text-emerald-600">{{ $ringkasan['hadir'] ?? 0 }}</div></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><div class="text-sm text-slate-500">Tidak hadir</div><div class="mt-2 text-3xl font-semibold text-red-500">{{ $ringkasan['tidak_hadir'] ?? 0 }}</div></div>
</div>

<div class="mt-4 rounded-2xl border border-slate-200 bg-white p-6">
    <h3 class="text-lg font-semibold">Jadwal piket mingguanmu</h3>
    @if ($mingguan->isEmpty())
        <p class="mt-3 text-sm text-slate-400">Kamu belum dijadwalkan piket oleh pembimbing.</p>
    @else
        <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($mingguan as $m)
                <div class="rounded-xl bg-brand-50 p-4">
                    <div class="font-semibold">{{ $m->nama_hari }}</div>
                    <div class="text-sm text-slate-600">{{ $m->area->nama }}</div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="mt-4 rounded-2xl border border-slate-200 bg-white">
    <div class="px-6 pt-5 text-lg font-semibold">Riwayat piket</div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                <tr><th class="px-6 py-4 font-medium">Tanggal</th><th class="px-3 py-4 font-medium">Area piket</th><th class="px-3 py-4 font-medium">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($jadwal as $p)
                <tr class="{{ $p->tanggal->isToday() ? 'bg-brand-50' : '' }}">
                    <td class="px-6 py-4 font-medium">{{ $p->tanggal->translatedFormat('l, d M Y') }} @if ($p->tanggal->isToday())<span class="ml-1 rounded-full bg-brand-500 px-2 py-0.5 text-[10px] font-semibold text-white">HARI INI</span>@endif</td>
                    <td class="px-3 py-4 text-slate-500">{{ $p->area->nama }}</td>
                    <td class="px-3 py-4"><x-badge :status="$p->status" /></td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-6 py-14 text-center text-slate-400">Kamu belum punya jadwal piket.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-6 py-4 text-sm text-slate-400">
        <span>Menampilkan {{ $jadwal->firstItem() ?? 0 }}–{{ $jadwal->lastItem() ?? 0 }} dari {{ $jadwal->total() }} jadwal</span><div>{{ $jadwal->links() }}</div>
    </div>
</div>
@endsection
