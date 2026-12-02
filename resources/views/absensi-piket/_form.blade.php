{{-- Field form jadwal piket. $prefix = '' (tambah) atau 'edit.' (edit via Alpine) --}}
@php $edit = $prefix === 'edit.'; @endphp
<div>
    <label class="mb-1.5 block text-sm text-slate-500">Nama siswa</label>
    <select name="siswa_id" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
        @unless ($edit)<option value="">Pilih siswa</option>@endunless
        @foreach ($siswas as $s)
            <option value="{{ $s->id }}" {!! $edit ? ':selected="edit.siswa_id == ' . $s->id . '"' : '' !!}>{{ $s->nama }} — {{ $s->kelas }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="mb-1.5 block text-sm text-slate-500">Area</label>
    <select name="area_piket_id" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
        @foreach ($areas as $a)
            <option value="{{ $a->id }}" {!! $edit ? ':selected="edit.area_piket_id == ' . $a->id . '"' : '' !!}>{{ $a->nama }}</option>
        @endforeach
    </select>
</div>
<div class="grid grid-cols-2 gap-3">
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Tanggal</label>
        <input type="date" name="tanggal" required
               {!! $edit ? ':value="edit.tanggal"' : 'value="' . $tanggalDefault . '"' !!}
               class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
    </div>
    @if (! empty($denganStatus))
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Status</label>
        <select name="status" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
            @foreach (['terjadwal' => 'Terjadwal', 'hadir' => 'Hadir', 'tidak_hadir' => 'Tidak Hadir'] as $v => $l)
                <option value="{{ $v }}" {!! ':selected="edit.status === \'' . $v . '\'"' !!}>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    @endif
</div>
