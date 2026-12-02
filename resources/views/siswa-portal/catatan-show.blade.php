@extends('layouts.app')
@section('title', 'Catatan Pembimbing')
@section('subtitle', 'Detail catatan')

@section('content')
<a href="{{ route('siswa.catatan') }}" class="mb-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-600">← Kembali ke daftar catatan</a>

<div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-8">
    <div class="flex items-start justify-between gap-4">
        <h2 class="text-2xl font-semibold">{{ $catatan->judul }}</h2>
        <x-badge :status="$catatan->status" />
    </div>
    <div class="mt-2 text-sm text-slate-500">Dari <strong>{{ $catatan->pembimbing->nama_lengkap }}</strong> • {{ $catatan->tanggal->translatedFormat('l, d F Y') }}</div>
    <div class="mt-6 whitespace-pre-line text-slate-700 leading-relaxed">{{ $catatan->isi }}</div>
    @if ($catatan->dibaca_pada)
        <div class="mt-8 border-t border-slate-100 pt-4 text-xs text-slate-400">Dibaca pada {{ $catatan->dibaca_pada->translatedFormat('d M Y, H.i') }}</div>
    @endif
</div>
@endsection
