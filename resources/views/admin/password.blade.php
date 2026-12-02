@extends('layouts.app')
@section('title', 'Ganti Password')
@section('subtitle', 'Keamanan akun admin')

@section('content')
<form method="POST" action="{{ route('admin.password.update') }}" class="max-w-xl space-y-5 rounded-2xl border border-slate-200 bg-white p-8">
    @csrf @method('PUT')
    <div><label class="mb-1.5 block text-sm text-slate-500">Password saat ini</label>
        <input type="password" name="password_lama" required autocomplete="current-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
    <div><label class="mb-1.5 block text-sm text-slate-500">Password baru (min. 8 karakter)</label>
        <input type="password" name="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
    <div><label class="mb-1.5 block text-sm text-slate-500">Ulangi password baru</label>
        <input type="password" name="password_confirmation" required autocomplete="new-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500"></div>
    <button class="rounded-xl bg-brand-500 px-6 py-3 text-sm font-semibold text-white hover:bg-brand-600">Simpan password</button>
</form>
@endsection
