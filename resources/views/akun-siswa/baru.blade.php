@extends('layouts.app')
@section('title', 'Password Awal Siswa')
@section('subtitle', 'Cetak atau unduh sekarang, password asli tidak bisa dilihat lagi nanti')

@section('content')
<div class="no-print mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-6 py-4 text-sm text-amber-800">
    <div class="flex items-start gap-2"><x-icon name="alert" class="mt-0.5 h-5 w-5 shrink-0" />
        <span>Password hanya tampil di halaman ini. Setelah klik <strong>Selesai</strong>, password awal tidak bisa dilihat lagi. Kalau siswa lupa, pakai <strong>Reset password</strong>.</span></div>
    <div class="flex gap-2">
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 font-semibold text-white hover:bg-brand-600"><x-icon name="printer" class="h-4 w-4" /> Cetak</button>
        <a href="{{ route('akun-siswa.unduh') }}" class="inline-flex items-center gap-2 rounded-xl border border-amber-300 bg-white px-4 py-2.5 font-semibold text-amber-800 hover:bg-amber-100"><x-icon name="download" class="h-4 w-4" /> Unduh XLSX</a>
        <form method="POST" action="{{ route('akun-siswa.selesai') }}">@csrf
            <button class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-semibold text-slate-700 hover:bg-slate-50">Selesai</button></form>
    </div>
</div>

@if (session('import_gagal') && count(session('import_gagal')))
    <div class="no-print mb-5 rounded-2xl border border-amber-200 bg-white px-5 py-4 text-sm text-amber-800">
        <div class="font-semibold">Beberapa baris Excel dilewati:</div>
        <ul class="mt-1 list-inside list-disc">@foreach (session('import_gagal') as $baris => $pesan)<li>Baris {{ $baris }}: {{ $pesan }}</li>@endforeach</ul>
    </div>
@endif

<p class="mb-3 text-sm text-slate-500">{{ count($akun) }} akun • Login di <strong>{{ url('/login') }}</strong> • Username = NIS</p>

<div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ($akun as $a)
        <div class="break-inside-avoid rounded-xl border border-dashed border-slate-300 bg-white p-4">
            <div class="text-xs uppercase tracking-wide text-slate-400">Akun Rayon Hub</div>
            <div class="mt-1 font-semibold">{{ $a['nama'] }} <span class="font-normal text-slate-400">• {{ $a['kelas'] }}</span></div>
            <div class="mt-3 grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-sm">
                <span class="text-slate-400">Username</span><span class="font-mono font-semibold">{{ $a['nis'] }}</span>
                <span class="text-slate-400">Password</span><span class="font-mono font-semibold">{{ $a['password'] }}</span>
            </div>
        </div>
    @endforeach
</div>
@endsection
