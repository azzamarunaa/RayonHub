@extends('layouts.app')
@section('title', 'Ketepatan Waktu')
@section('subtitle', 'Pantau pola keterlambatan dan disiplin waktu siswa')

@section('content')
@php $rank0 = ($halaman->currentPage() - 1) * $perHalaman; @endphp

<form method="GET" class="grid gap-3 md:grid-cols-[1fr_auto_auto_auto] md:items-end">
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Cari siswa</label>
        <div class="relative"><x-icon name="search" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama siswa..." class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-4 outline-none focus:border-brand-500"></div>
    </div>
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Periode</label>
        <select name="periode" onchange="this.form.submit()" class="w-full rounded-xl border border-brand-500 bg-brand-50 px-4 py-3 text-brand-600 outline-none">
            @foreach ($opsiPeriode as $v => $l)<option value="{{ $v }}" @selected($periode === $v)>{{ $l }}</option>@endforeach
        </select>
    </div>
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Kelas</label>
        <select name="kelas" onchange="this.form.submit()" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none">
            <option value="">Semua kelas</option>
            @foreach ($daftarKelas as $k)<option value="{{ $k }}" @selected($kelas === $k)>{{ $k }}</option>@endforeach
        </select>
    </div>
    <a href="{{ route('ketepatan.pdf', array_filter(['periode' => $periode, 'kelas' => $kelas, 'q' => $q])) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 font-semibold hover:bg-slate-50">
        <x-icon name="download" class="h-5 w-5" /> Unduh PDF</a>
</form>

<div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><div class="flex justify-between text-sm text-slate-500">Rata-rata Ketepatan<span class="h-2 w-2 rounded-full bg-emerald-500"></span></div>
        <div class="mt-2 text-3xl font-semibold">{{ str_replace('.', ',', $rataRata) }}%</div></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><div class="flex justify-between text-sm text-slate-500">Total Keterlambatan<span class="h-2 w-2 rounded-full bg-brand-500"></span></div>
        <div class="mt-2 flex items-end justify-between"><span class="text-3xl font-semibold">{{ $totalTerlambat }}</span><span class="text-xs text-amber-600">{{ $siswaTerlambat }} siswa</span></div></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><div class="flex justify-between text-sm text-slate-500">Akumulasi Menit<span class="h-2 w-2 rounded-full bg-amber-500"></span></div>
        <div class="mt-2 flex items-end justify-between"><span class="text-3xl font-semibold">{{ $akumulasiMenit }} mnt</span><span class="text-xs text-amber-600">{{ $labelPeriode }}</span></div></div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5"><div class="flex justify-between text-sm text-slate-500">Tepat Waktu Penuh<span class="h-2 w-2 rounded-full bg-blue-500"></span></div>
        <div class="mt-2 flex items-end justify-between"><span class="text-3xl font-semibold">{{ $tepatPenuh }} siswa</span><span class="text-xs text-blue-600">{{ str_replace('.', ',', $persenTepatPenuh) }}%</span></div></div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-[1fr_400px]">
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h3 class="text-lg font-semibold">Tren Ketepatan Waktu</h3>
        <p class="text-sm text-slate-400">Persentase kedatangan tepat waktu per minggu</p>
        @if ($tren->isEmpty())
            <p class="py-20 text-center text-sm text-slate-400">Belum ada data kehadiran pada periode ini.</p>
        @else
            <div class="mt-4 flex h-64 gap-3">
                <div class="flex flex-col justify-between pb-6 text-[11px] text-slate-400"><span>100%</span><span>75%</span><span>50%</span><span>25%</span><span>0%</span></div>
                <div class="flex flex-1 items-end justify-around border-b border-l border-slate-200">
                    @foreach ($tren as $t)
                        <div class="flex h-full w-full flex-col items-center justify-end pb-0">
                            <span class="mb-1 text-xs font-semibold text-brand-500">{{ $t['persen'] }}%</span>
                            <div class="w-14 rounded-t-md bg-brand-500" style="height: calc({{ $t['persen'] }}% - 1.5rem)"></div>
                            <span class="mt-1 h-5 text-[11px] text-slate-400">{{ $t['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h3 class="text-lg font-semibold">Distribusi Terlambat</h3>
        <p class="text-sm text-slate-400">Berdasarkan durasi</p>
        @php $maksDist = max(1, $distribusi->max('jumlah')); @endphp
        <div class="mt-5 space-y-5">
            @foreach ($distribusi as $d)
                <div>
                    <div class="mb-1.5 flex justify-between text-sm"><span class="text-slate-600">{{ $d['label'] }}</span><span class="font-semibold" style="color: {{ $d['warna'] }}">{{ $d['jumlah'] }} kejadian</span></div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full" style="width: {{ $d['jumlah'] / $maksDist * 100 }}%; background: {{ $d['warna'] }}"></div></div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-5 rounded-2xl border border-slate-200 bg-white">
    <div class="flex items-center justify-between px-6 py-5">
        <h3 class="text-lg font-semibold">Peringkat Ketepatan Waktu</h3>
        <span class="text-sm text-slate-400">Urutkan: <span class="ml-1 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Tertinggi</span></span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                <tr><th class="px-6 py-4 font-medium">Nama siswa</th><th class="px-3 py-4 font-medium">Kelas</th><th class="px-3 py-4 text-center font-medium">Jumlah terlambat</th><th class="px-3 py-4 text-center font-medium">Total menit</th><th class="px-3 py-4 text-center font-medium">Tepat waktu</th><th class="px-3 py-4 text-center font-medium">Persentase</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($halaman as $i => $r)
                @php $w = $r['persen'] >= 95 ? 'bg-emerald-50 text-emerald-700' : ($r['persen'] >= 90 ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700'); @endphp
                <tr class="hover:bg-slate-50/60">
                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-7 w-7 items-center justify-center rounded-full text-xs {{ $rank0 + $i < 3 ? 'bg-brand-50 text-brand-600' : 'bg-slate-100 text-slate-400' }}">{{ $rank0 + $i + 1 }}</span><span class="font-medium">{{ $r['siswa']->nama }}</span></div></td>
                    <td class="px-3 py-4 text-slate-500">{{ $r['siswa']->kelas }}</td>
                    <td class="px-3 py-4 text-center font-semibold {{ $r['telat'] ? 'text-amber-600' : 'text-emerald-600' }}">{{ $r['telat'] }}</td>
                    <td class="px-3 py-4 text-center text-slate-500">{{ $r['menit'] }} menit</td>
                    <td class="px-3 py-4 text-center text-slate-500">{{ $r['tepat'] }} hari</td>
                    <td class="px-3 py-4 text-center"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $w }}">{{ $r['persen'] }}%</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-14 text-center text-slate-400">Belum ada data pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-6 py-4 text-sm text-slate-400">
        <span>Menampilkan {{ $halaman->firstItem() ?? 0 }}–{{ $halaman->lastItem() ?? 0 }} dari {{ $halaman->total() }} siswa</span>
        <div>{{ $halaman->links() }}</div>
    </div>
</div>
@endsection
