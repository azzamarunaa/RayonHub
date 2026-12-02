@extends('layouts.app')
@section('title', 'Rekapan Siswa')
@section('subtitle', 'Analisis riwayat kehadiran setiap siswa dalam satu tampilan')

@section('content')
@php
    $qs = array_filter(['q' => $q, 'kelas' => $kelas, 'dari' => $dari->toDateString(), 'sampai' => $sampai->toDateString()]);
@endphp

<form method="GET" class="grid gap-3 md:grid-cols-[1fr_auto_auto_auto] md:items-end">
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Cari siswa</label>
        <div class="relative"><x-icon name="search" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau NIS..." class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-4 outline-none focus:border-brand-500"></div>
    </div>
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Rentang tanggal</label>
        <div class="flex items-center gap-2 rounded-xl border border-brand-500 bg-brand-50 px-3 py-2.5 text-brand-600">
            <input type="date" name="dari" value="{{ $dari->toDateString() }}" onchange="this.form.submit()" class="bg-transparent outline-none">
            <span>–</span>
            <input type="date" name="sampai" value="{{ $sampai->toDateString() }}" onchange="this.form.submit()" class="bg-transparent outline-none">
        </div>
    </div>
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Kelas</label>
        <select name="kelas" onchange="this.form.submit()" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none">
            <option value="">Semua kelas</option>
            @foreach ($daftarKelas as $k)<option value="{{ $k }}" @selected($kelas === $k)>{{ $k }}</option>@endforeach
        </select>
    </div>
    <a href="{{ route('rekapan.export', $qs) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 font-semibold hover:bg-slate-50">
        <x-icon name="file" class="h-5 w-5" /> Ekspor XLSX</a>
</form>

<div class="mt-5 grid gap-5 xl:grid-cols-[1fr_380px]">
    {{-- Tabel rekap --}}
    <div class="rounded-2xl border border-slate-200 bg-white">
        <div class="flex items-center justify-between px-6 py-5">
            <div>
                <h3 class="text-lg font-semibold">Rekapan {{ $dari->translatedFormat('d M') }} – {{ $sampai->translatedFormat('d M Y') }}</h3>
                <p class="text-sm text-slate-400">{{ $hariEfektif }} hari efektif • diperbarui {{ now()->translatedFormat('d M Y') }}</p>
            </div>
            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">{{ $rekap->total() }} siswa</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                    <tr><th class="px-6 py-4 font-medium">Nama siswa</th><th class="px-3 py-4 font-medium">Kelas</th>
                        <th class="px-3 py-4 text-center font-medium">Hadir</th><th class="px-3 py-4 text-center font-medium">Sakit</th><th class="px-3 py-4 text-center font-medium">Izin</th><th class="px-3 py-4 text-center font-medium">Alpa</th><th class="px-3 py-4 text-center font-medium">Telat</th><th class="px-3 py-4 text-center font-medium">Detail</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse ($rekap as $s)
                    @php $dipilih = $terpilih && $terpilih->id === $s->id; @endphp
                    <tr class="{{ $dipilih ? 'bg-brand-50' : 'hover:bg-slate-50/60' }}">
                        <td class="px-6 py-4"><div class="font-semibold {{ $dipilih ? 'text-brand-600' : '' }}">{{ $s->nama }}</div><div class="text-xs text-slate-400">{{ $s->nis }}</div></td>
                        <td class="px-3 py-4 text-slate-500">{{ $s->kelas }}</td>
                        <td class="px-3 py-4 text-center text-base font-semibold text-emerald-600">{{ $s->hadir }}</td>
                        <td class="px-3 py-4 text-center {{ $s->sakit ? 'font-semibold text-violet-600' : 'text-slate-300' }}">{{ $s->sakit }}</td>
                        <td class="px-3 py-4 text-center {{ $s->izin ? 'font-semibold text-blue-600' : 'text-slate-300' }}">{{ $s->izin }}</td>
                        <td class="px-3 py-4 text-center {{ $s->alpa ? 'font-semibold text-red-500' : 'text-slate-300' }}">{{ $s->alpa }}</td>
                        <td class="px-3 py-4 text-center {{ $s->telat ? 'font-semibold text-amber-600' : 'text-slate-300' }}">{{ $s->telat }}</td>
                        <td class="px-3 py-4 text-center">
                            <a href="{{ route('rekapan.index', $qs + ['siswa' => $s->id, 'page' => $rekap->currentPage()]) }}"
                               class="inline-flex rounded-lg p-2 {{ $dipilih ? 'bg-brand-500 text-white' : 'bg-slate-50 text-slate-500 hover:bg-slate-100' }}" aria-label="Detail"><x-icon name="chevron-right" class="h-4 w-4" /></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-16 text-center text-slate-400">Tidak ada data siswa.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-6 py-4 text-sm text-slate-400">
            <span>Menampilkan {{ $rekap->firstItem() ?? 0 }}–{{ $rekap->lastItem() ?? 0 }} dari {{ $rekap->total() }} siswa</span>
            <div>{{ $rekap->links() }}</div>
        </div>
    </div>

    {{-- Panel detail --}}
    <div class="space-y-5">
        @if ($terpilih && $detail)
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-50 text-lg font-semibold text-brand-600">{{ $terpilih->inisial }}</span>
                    <div><div class="text-lg font-semibold">{{ $terpilih->nama }}</div><div class="text-xs text-slate-400">{{ $terpilih->kelas }} • NIS {{ $terpilih->nis }}</div></div>
                </div>
                <div class="mt-5 flex items-center justify-between rounded-xl bg-slate-50 px-5 py-4">
                    <div><div class="text-sm text-slate-500">Persentase kehadiran</div><div class="text-xs text-slate-400">{{ $dari->translatedFormat('d M') }} – {{ $sampai->translatedFormat('d M Y') }}</div></div>
                    <div class="text-4xl font-bold text-emerald-600">{{ $detail['persen'] }}%</div>
                </div>
                <div class="mt-3 grid grid-cols-4 gap-2 text-center">
                    @foreach ([['hadir', 'Hadir', 'text-emerald-600'], ['sakit', 'Sakit', 'text-violet-600'], ['izin', 'Izin', 'text-blue-600'], ['terlambat', 'Telat', 'text-amber-600']] as [$k, $l, $w])
                        <div class="rounded-xl bg-slate-50 py-3"><div class="text-xl font-medium {{ $w }}">{{ $detail['hitung'][$k] ?? 0 }}</div><div class="text-[11px] text-slate-400">{{ $l }}</div></div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h3 class="text-lg font-semibold">Riwayat Absensi</h3>
                <p class="text-sm text-slate-400">Aktivitas terbaru siswa</p>
                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($detail['riwayat'] as $r)
                        <div class="flex items-center gap-3 py-3">
                            <span class="w-14 shrink-0 rounded-lg bg-slate-50 py-2 text-center text-xs font-semibold text-slate-600">{{ $r->tanggal->translatedFormat('d M') }}</span>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-medium capitalize">{{ $r->status }}</div>
                                <div class="text-xs text-slate-400">
                                    @if ($r->jam_masuk){{ str_replace(':', '.', substr($r->jam_masuk, 0, 5)) }}@if ($r->menit_terlambat) • {{ $r->menit_terlambat }} menit @endif
                                    @else {{ $r->keterangan ?: '—' }} @endif
                                </div>
                            </div>
                            <x-badge :status="$r->status" />
                        </div>
                    @empty
                        <p class="py-6 text-sm text-slate-400">Belum ada riwayat pada rentang ini.</p>
                    @endforelse
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-400">Pilih siswa untuk melihat detail riwayat.</div>
        @endif
    </div>
</div>
@endsection
