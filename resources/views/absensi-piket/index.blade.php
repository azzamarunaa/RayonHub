@extends('layouts.app')
@section('title', 'Absensi Piket')
@section('subtitle', 'Pantau pelaksanaan piket dan kebersihan area rayon')

@section('content')
<div x-data="{
        tambah: false,
        edit: null,
        buka(p) { this.edit = p; },
        urlUbah() { return '{{ url('absensi-piket') }}/' + this.edit.id; }
     }">

<form method="GET" class="no-print grid gap-3 md:grid-cols-[1fr_auto_auto_auto] md:items-end">
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Cari petugas piket</label>
        <div class="relative"><x-icon name="search" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama siswa..." class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-4 outline-none focus:border-brand-500"></div>
    </div>
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Tanggal</label>
        <input type="date" name="tanggal" value="{{ $tanggal->toDateString() }}" onchange="this.form.submit()" class="rounded-xl border border-brand-500 bg-brand-50 px-4 py-3 text-brand-600 outline-none">
    </div>
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Area</label>
        <select name="area" onchange="this.form.submit()" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 outline-none">
            <option value="">Semua area</option>
            @foreach ($areas as $a)<option value="{{ $a->id }}" @selected($areaId == $a->id)>{{ $a->nama }}</option>@endforeach
        </select>
    </div>
    <button type="button" @click="tambah = true" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-500 px-5 py-3 font-semibold text-white shadow-sm shadow-brand-500/30 hover:bg-brand-600">
        <x-icon name="calendar" class="h-5 w-5" /> Tambah Jadwal
    </button>
</form>

{{-- Kartu ringkasan --}}
<div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between text-sm text-slate-500">Petugas Hari Ini<span class="rounded-xl bg-brand-50 p-2.5 text-brand-500"><x-icon name="users" /></span></div>
        <div class="mt-3 text-3xl font-semibold">{{ $totalPetugas }} <span class="text-xl">siswa</span></div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between text-sm text-slate-500">Sudah Hadir<span class="rounded-xl bg-emerald-50 p-2.5 text-emerald-600"><x-icon name="check-circle" /></span></div>
        <div class="mt-3 text-3xl font-semibold">{{ $ringkasan['hadir'] ?? 0 }} <span class="text-xl">siswa</span></div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between text-sm text-slate-500">Tidak Hadir<span class="rounded-xl bg-red-50 p-2.5 text-red-500"><x-icon name="x-circle" /></span></div>
        <div class="mt-3 text-3xl font-semibold">{{ $ringkasan['tidak_hadir'] ?? 0 }} <span class="text-xl">siswa</span></div>
    </div>
    <div class="rounded-2xl bg-slate-800 p-5 text-white">
        <div class="flex items-center justify-between text-sm text-slate-300">Status Kebersihan
            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $labelKebersihan === 'Baik' ? 'bg-emerald-50 text-emerald-700' : ($labelKebersihan === 'Cukup' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-600') }}">● {{ $labelKebersihan }}</span></div>
        <div class="mt-5 h-2 overflow-hidden rounded-full bg-slate-600"><div class="h-full rounded-full bg-brand-500" style="width: {{ $persenArea }}%"></div></div>
        <div class="mt-3 text-sm text-slate-300">{{ $terverifikasi }} dari {{ $totalArea }} area sudah diverifikasi</div>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-[1fr_380px]">
    {{-- Jadwal --}}
    <div class="rounded-2xl border border-slate-200 bg-white">
        <div class="flex items-center justify-between px-6 py-5">
            <div>
                <h3 class="text-lg font-semibold">Jadwal Piket {{ $tanggal->isToday() ? 'Hari Ini' : $tanggal->translatedFormat('d M Y') }}</h3>
                <p class="text-sm text-slate-400">{{ $tanggal->translatedFormat('l') }} • {{ $totalPetugas }} petugas</p>
            </div>
            <button type="button" onclick="window.print()" class="no-print inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                <x-icon name="printer" class="h-4 w-4" /> Cetak Jadwal</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                    <tr><th class="px-6 py-4 font-medium">Nama</th><th class="px-3 py-4 font-medium">Kelas</th><th class="px-3 py-4 font-medium">Area piket</th><th class="px-3 py-4 font-medium">Status</th><th class="no-print px-3 py-4 text-center font-medium">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse ($jadwal as $p)
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-6 py-4"><div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-50 text-xs font-medium text-brand-600">{{ $p->siswa->inisial }}</span>
                            <span class="font-medium">{{ $p->siswa->nama }}</span></div></td>
                        <td class="px-3 py-4 text-slate-500">{{ $p->siswa->kelas }}</td>
                        <td class="px-3 py-4 text-slate-500">{{ $p->area->nama }}</td>
                        <td class="px-3 py-4"><x-badge :status="$p->status" /></td>
                        <td class="no-print px-3 py-4 text-center">
                            <button type="button" aria-label="Edit"
                                    @click='buka(@js(["id" => $p->id, "siswa_id" => $p->siswa_id, "area_piket_id" => $p->area_piket_id, "tanggal" => $p->tanggal->toDateString(), "status" => $p->status]))'
                                    class="rounded-lg p-2 text-slate-500 hover:bg-slate-100"><x-icon name="edit" class="h-4 w-4" /></button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-16 text-center text-slate-400">Belum ada jadwal piket pada tanggal ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="no-print flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-6 py-4 text-sm text-slate-400">
            <span>Menampilkan {{ $jadwal->firstItem() ?? 0 }}–{{ $jadwal->lastItem() ?? 0 }} dari {{ $jadwal->total() }} jadwal</span>
            <div>{{ $jadwal->links() }}</div>
        </div>
    </div>

    {{-- Verifikasi area --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6">
        <h3 class="text-lg font-semibold">Verifikasi Area</h3>
        <p class="text-sm text-slate-400">Checklist kebersihan {{ $tanggal->isToday() ? 'hari ini' : $tanggal->translatedFormat('d M Y') }}</p>
        <div class="mt-4 max-h-[26rem] space-y-1 overflow-y-auto">
            @forelse ($areas as $area)
                @php $v = $verifikasi->get($area->id); $ok = (bool) $v?->diverifikasi_pada; @endphp
                <form method="POST" action="{{ route('absensi-piket.verifikasi', $area) }}">
                    @csrf
                    <input type="hidden" name="tanggal" value="{{ $tanggal->toDateString() }}">
                    <input type="hidden" name="area" value="{{ $areaId }}">
                    <input type="hidden" name="q" value="{{ $q }}">
                    <button class="flex w-full items-center gap-3 rounded-xl px-2 py-2.5 text-left hover:bg-slate-50" title="Klik untuk {{ $ok ? 'membatalkan' : 'menandai' }} verifikasi">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md border-2 {{ $ok ? 'border-emerald-500 bg-emerald-500 text-white' : 'border-slate-300' }}">
                            @if ($ok)<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>@endif
                        </span>
                        <span class="flex-1 text-sm">{{ $area->nama }}</span>
                        <span class="text-xs text-slate-400">{{ $ok ? $v->diverifikasi_pada->format('H.i') : '—' }}</span>
                    </button>
                </form>
            @empty
                <p class="py-6 text-sm text-slate-400">Belum ada area piket.</p>
            @endforelse
        </div>
        @if ($totalArea - $terverifikasi > 0)
            <div class="mt-4 flex items-start gap-2 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">
                <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" /> {{ $totalArea - $terverifikasi }} area belum diverifikasi.
            </div>
        @endif
    </div>
</div>

{{-- Modal tambah --}}
<div x-show="tambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4" @keydown.escape.window="tambah = false">
    <form method="POST" action="{{ route('absensi-piket.store') }}" class="w-full max-w-md space-y-4 rounded-2xl bg-white p-6 shadow-2xl" @click.outside="tambah = false">
        @csrf
        <div class="flex items-start justify-between">
            <div><h3 class="text-lg font-semibold">Tambah Jadwal Piket</h3><p class="text-sm text-slate-400">Tentukan petugas dan area piket pada tanggal ini.</p></div>
            <button type="button" @click="tambah = false" class="text-slate-400 hover:text-slate-600"><x-icon name="x" /></button>
        </div>
        @include('absensi-piket._form', ['prefix' => '', 'tanggalDefault' => $tanggal->toDateString()])
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="tambah = false" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600">Batal</button>
            <button class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600"><x-icon name="save" class="h-4 w-4" /> Simpan Jadwal</button>
        </div>
    </form>
</div>

{{-- Modal edit --}}
<div x-show="edit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4" @keydown.escape.window="edit = null">
    <template x-if="edit">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl" @click.outside="edit = null">
            <form method="POST" :action="urlUbah()" class="space-y-4">
                @csrf @method('PUT')
                <div class="flex items-start justify-between">
                    <div><h3 class="text-lg font-semibold">Edit Jadwal Piket</h3><p class="text-sm text-slate-400">Perbarui petugas dan area piket.</p></div>
                    <button type="button" @click="edit = null" class="text-slate-400 hover:text-slate-600"><x-icon name="x" /></button>
                </div>
                @include('absensi-piket._form', ['prefix' => 'edit.', 'denganStatus' => true])
                <div class="flex items-center justify-between pt-2">
                    <button type="submit" form="hapus-piket" onclick="return confirm('Hapus jadwal piket ini?')" class="inline-flex items-center gap-1.5 text-sm font-semibold text-red-500 hover:text-red-600"><x-icon name="trash" class="h-4 w-4" /> Hapus</button>
                    <div class="flex gap-3">
                        <button type="button" @click="edit = null" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600">Batal</button>
                        <button class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600"><x-icon name="save" class="h-4 w-4" /> Simpan Jadwal</button>
                    </div>
                </div>
            </form>
            <form id="hapus-piket" method="POST" :action="urlUbah()" class="hidden">@csrf @method('DELETE')</form>
        </div>
    </template>
</div>
</div>
@endsection
