<x-asrama.input label="Nama habit" name="name" :value="$h?->name" required/>
<x-asrama.input label="Deskripsi" name="description" :value="$h?->description"/>
<div class="flex flex-col gap-1.5"><label class="text-label-lg">Jenis isian</label>
  <select name="type" class="h-12 rounded-xl border border-outline-variant px-3 bg-surface-container-lowest"><option value="boolean" @selected(old('type', $h?->type)==='boolean')>Ya/Tidak</option><option value="count" @selected(old('type', $h?->type)==='count')>Angka</option></select></div>
<x-asrama.input label="Satuan" name="unit" :value="$h?->unit"/>
<x-asrama.input label="Batas atas" name="max_value" type="number" step="0.5" :value="$h?->max_value"/>
<x-asrama.input label="Urutan" name="sort_order" type="number" min="1" :value="$h?->sort_order ?? ($nextSortOrder ?? 1)" hint="Urutan habit lain akan bergeser otomatis agar tidak ada angka ganda."/>
<label class="flex items-center gap-3 min-h-12"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="w-5 h-5 accent-primary-container" @checked(old('is_active', $h?->is_active ?? true))>Aktif</label>
