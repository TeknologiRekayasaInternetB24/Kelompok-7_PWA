@props(['month', 'map' => []])
@php
  $start = $month->copy()->startOfMonth();
  $offset = ($start->dayOfWeekIso - 1);
  $cls = function ($p) {
    if ($p === null) return 'bg-surface-container text-on-surface-variant';
    if ($p >= 80) return 'bg-primary-container text-white';
    if ($p >= 50) return 'bg-secondary-container text-on-secondary-container';
    return 'bg-clay text-white';
  };
@endphp
<div>
  <div class="grid grid-cols-7 gap-1.5 text-center text-label-sm text-on-surface-variant mb-1.5">@foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $d)<span>{{ $d }}</span>@endforeach</div>
  <div class="grid grid-cols-7 gap-1.5">
    @for($i = 0; $i < $offset; $i++)<span></span>@endfor
    @for($d = 1; $d <= $month->daysInMonth; $d++)
      @php $key = $month->copy()->day($d)->toDateString(); $p = $map[$key] ?? null; @endphp
      <div title="{{ $d }} {{ $month->translatedFormat('F') }}: {{ $p === null ? 'belum diisi' : $p.'%' }}" class="aspect-square rounded-lg flex items-center justify-center text-label-md {{ $cls($p) }}">{{ $d }}</div>
    @endfor
  </div>
  <div class="flex flex-wrap items-center gap-3 mt-3 text-body-sm text-on-surface-variant">
    <span class="flex items-center gap-1"><i class="w-3 h-3 rounded bg-surface-container"></i>Kosong</span>
    <span class="flex items-center gap-1"><i class="w-3 h-3 rounded bg-clay"></i>&lt;50%</span>
    <span class="flex items-center gap-1"><i class="w-3 h-3 rounded bg-secondary-container"></i>50-79%</span>
    <span class="flex items-center gap-1"><i class="w-3 h-3 rounded bg-primary-container"></i>≥80%</span>
  </div>
</div>
