@extends('layouts.app')
@section('title', 'Akun Siswa')
@section('subtitle', 'Kelola akun login siswa dan reset password')

@section('content')
<div class="grid gap-3 md:grid-cols-[1fr_auto] md:items-center">
    <div class="rounded-2xl border border-slate-200 bg-white px-6 py-4 text-sm text-slate-600">
        <strong class="text-slate-800">{{ $totalSiswa - $belumPunya }}</strong> dari <strong class="text-slate-800">{{ $totalSiswa }}</strong> siswa sudah punya akun.
        Siswa login di <span class="font-semibold text-brand-600">{{ url('/login') }}</span> dengan <strong>NIS</strong> sebagai username dan password awal,
        lalu <strong>wajib mengganti password</strong> saat login pertama.
    </div>
    @if ($belumPunya > 0)
        <form method="POST" action="{{ route('akun-siswa.buat-semua') }}">
            @csrf
            <button class="w-full rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-brand-500/30 hover:bg-brand-600">Buat akun untuk {{ $belumPunya }} siswa</button>
        </form>
    @endif
</div>

<form method="GET" class="mt-4 grid gap-3 md:grid-cols-[1fr_auto]">
    <div class="relative"><x-icon name="search" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau NIS..." class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-4 outline-none focus:border-brand-500"></div>
    <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none">
        <option value="">Semua status akun</option>
        <option value="sudah" @selected($status === 'sudah')>Sudah punya akun</option>
        <option value="belum" @selected($status === 'belum')>Belum punya akun</option>
    </select>
</form>

<div class="mt-4 rounded-2xl border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                <tr><th class="px-6 py-4 font-medium">Nama siswa</th><th class="px-3 py-4 font-medium">Kelas</th><th class="px-3 py-4 font-medium">Username (NIS)</th><th class="px-3 py-4 font-medium">Status akun</th><th class="px-3 py-4 text-center font-medium">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse ($siswas as $s)
                <tr class="hover:bg-slate-50/60">
                    <td class="px-6 py-4 font-semibold">{{ $s->nama }}</td>
                    <td class="px-3 py-4 text-slate-500">{{ $s->kelas }}</td>
                    <td class="px-3 py-4 font-mono text-slate-600">{{ $s->nis }}</td>
                    <td class="px-3 py-4">
                        @if (! $s->user_id)
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-500">● Belum ada akun</span>
                        @elseif ($s->user?->must_change_password)
                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">● Belum ganti password</span>
                        @else
                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">● Aktif</span>
                        @endif
                    </td>
                    <td class="px-3 py-4 text-center">
                        <form method="POST" action="{{ route('akun-siswa.reset', $s) }}"
                              onsubmit="return confirm('{{ $s->user_id ? 'Kembalikan password ' . e($s->nama) . ' ke NIS? Siswa wajib menggantinya lagi saat login.' : 'Buat akun untuk ' . e($s->nama) . '?' }}')">
                            @csrf
                            <button class="text-sm font-semibold text-brand-600 hover:underline">{{ $s->user_id ? 'Reset password ke NIS' : 'Buat akun' }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-14 text-center text-slate-400">Belum ada siswa. Tambahkan lewat menu Absensi Siswa.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-6 py-4 text-sm text-slate-400">
        <span>Menampilkan {{ $siswas->firstItem() ?? 0 }}–{{ $siswas->lastItem() ?? 0 }} dari {{ $siswas->total() }} siswa</span>
        <div>{{ $siswas->links() }}</div>
    </div>
</div>
@endsection
