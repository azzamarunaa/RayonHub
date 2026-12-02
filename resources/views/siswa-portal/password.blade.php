@extends('layouts.app')
@section('title', 'Ganti Password')
@section('subtitle', 'Jaga akunmu tetap aman')

@section('content')
@if ($wajib)
    <div class="mb-5 flex max-w-xl items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
        <x-icon name="alert" class="mt-0.5 h-5 w-5 shrink-0" />
        <span><strong>Selamat datang, {{ $siswa->nama }}!</strong> Demi keamanan, ganti password awalmu (yaitu NIS) dengan password baru sebelum melanjutkan.</span>
    </div>
@endif

<form method="POST" action="{{ route('siswa.password.update') }}" class="max-w-xl space-y-5 rounded-2xl border border-slate-200 bg-white p-8">
    @csrf @method('PUT')
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Password saat ini {{ $wajib ? '(NIS kamu)' : '' }}</label>
        <input type="password" name="password_lama" required autocomplete="current-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
    </div>
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Password baru</label>
        <input type="password" name="password" required minlength="6" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
        <p class="mt-1 text-xs text-slate-400">Minimal 6 karakter dan tidak boleh sama dengan NIS.</p>
    </div>
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Ulangi password baru</label>
        <input type="password" name="password_confirmation" required autocomplete="new-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
    </div>
    <div class="flex justify-end gap-3 pt-2">
        @unless ($wajib)<a href="{{ route('siswa.beranda') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>@endunless
        <button class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-6 py-3 text-sm font-semibold text-white hover:bg-brand-600"><x-icon name="save" class="h-4 w-4" /> Simpan Password</button>
    </div>
    <p class="text-xs text-slate-400">Lupa password? Minta pembimbing mereset passwordmu, nanti kembali menjadi NIS.</p>
</form>
@endsection
