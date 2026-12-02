@props(['status'])
@php
$map = [
 'hadir'       => ['Hadir',       'bg-emerald-50 text-emerald-700', 'bg-emerald-500'],
 'terlambat'   => ['Terlambat',   'bg-amber-50 text-amber-700',     'bg-amber-500'],
 'sakit'       => ['Sakit',       'bg-violet-50 text-violet-700',   'bg-violet-500'],
 'izin'        => ['Izin',        'bg-blue-50 text-blue-700',       'bg-blue-500'],
 'alpa'        => ['Alpa',        'bg-red-50 text-red-600',         'bg-red-500'],
 'tidak_hadir' => ['Tidak Hadir', 'bg-red-50 text-red-600',         'bg-red-500'],
 'terjadwal'   => ['Terjadwal',   'bg-slate-100 text-slate-600',    'bg-slate-500'],
 'draf'        => ['Draf',        'bg-slate-100 text-slate-600',    'bg-slate-400'],
 'terkirim'    => ['Terkirim',    'bg-blue-50 text-blue-700',       'bg-blue-500'],
 'dibaca'      => ['Dibaca',      'bg-emerald-50 text-emerald-700', 'bg-emerald-500'],
];
[$label, $warna, $titik] = $map[$status] ?? [ucfirst($status), 'bg-slate-100 text-slate-600', 'bg-slate-400'];
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $warna }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $titik }}"></span>{{ $label }}
</span>
