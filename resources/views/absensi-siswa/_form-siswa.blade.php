{{-- Field form siswa. $edit = true -> nilai diambil dari state Alpine "edit" --}}
<div>
    <label class="mb-1.5 block text-sm text-slate-500">NIS</label>
    <input type="text" name="nis" required maxlength="20" placeholder="Contoh: 202611084"
           {!! $edit ? ':value="edit.nis"' : 'value="' . e(old('nis')) . '"' !!}
           class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
</div>
<div>
    <label class="mb-1.5 block text-sm text-slate-500">Nama siswa</label>
    <input type="text" name="nama" required maxlength="100" placeholder="Nama lengkap"
           {!! $edit ? ':value="edit.nama"' : 'value="' . e(old('nama')) . '"' !!}
           class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
</div>
<div class="grid grid-cols-2 gap-3">
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Kelas</label>
        <input type="text" name="kelas" required maxlength="20" placeholder="PPLG XI-1"
               {!! $edit ? ':value="edit.kelas"' : 'value="' . e(old('kelas')) . '"' !!}
               class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
    </div>
    <div>
        <label class="mb-1.5 block text-sm text-slate-500">Jurusan <span class="text-slate-300">(opsional)</span></label>
        <input type="text" name="jurusan" maxlength="50" placeholder="PPLG"
               {!! $edit ? ':value="edit.jurusan"' : 'value="' . e(old('jurusan')) . '"' !!}
               class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-brand-500">
    </div>
</div>
