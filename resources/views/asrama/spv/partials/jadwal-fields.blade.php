@php $d = $s?->duty_date?->toDateString() ?? $date->toDateString(); @endphp
<div class="flex flex-col gap-1"><label class="text-label-md">Petugas</label>
  <select name="resident_id" required class="h-12 rounded-xl border border-outline-variant px-2 bg-surface-container-lowest"><option value="">Pilih penghuni</option>
  @foreach($residents as $r)<option value="{{ $r->id }}" @selected(old('resident_id', $s?->resident_id) == $r->id)>{{ $r->full_name }}</option>@endforeach</select>
  @error('resident_id')<p class="text-clay text-body-sm">{{ $message }}</p>@enderror</div>
<div class="flex flex-col gap-1"><label class="text-label-md">Tugas / area</label>
  <select name="duty_task_id" required class="h-12 rounded-xl border border-outline-variant px-2 bg-surface-container-lowest"><option value="">Pilih tugas</option>
  @foreach($tasks as $t)<option value="{{ $t->id }}" @selected(old('duty_task_id', $s?->duty_task_id) == $t->id)>{{ $t->name }}</option>@endforeach</select>
  @error('duty_task_id')<p class="text-clay text-body-sm">{{ $message }}</p>@enderror</div>
<div class="flex flex-col gap-1"><label class="text-label-md">Tanggal</label>
  <input type="date" name="duty_date" required value="{{ old('duty_date', $d) }}" class="h-12 rounded-xl border border-outline-variant px-3 bg-surface-container-lowest">
  @error('duty_date')<p class="text-clay text-body-sm font-medium">{{ $message }}</p>@enderror</div>
