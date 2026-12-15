@extends('asrama.layouts.app')
@section('title', 'Daily Habit')
@section('content')
<div class="lg:grid lg:grid-cols-2 lg:gap-4 flex flex-col gap-4 items-start">
  <x-asrama.card title="Checklist Habit" icon="checklist" class="w-full">
    <form method="GET" class="flex items-end gap-2">
      <div class="flex-1"><label for="tgl" class="text-label-md text-on-surface-variant">Tanggal</label>
        <input id="tgl" type="date" name="tanggal" value="{{ $date->toDateString() }}" max="{{ $today->toDateString() }}" min="{{ $today->copy()->subDays(60)->toDateString() }}" onchange="this.form.submit()" class="h-12 w-full rounded-xl border border-outline-variant bg-surface-container-lowest px-3"></div>
      @if(! $date->isSameDay($today))<x-asrama.button variant="soft" :href="route('app.habit')">Hari ini</x-asrama.button>@endif
    </form>
    <p class="text-body-sm text-on-surface-variant">{{ $date->translatedFormat('l, d F Y') }}</p>

    @if(! $resident)
      <x-asrama.empty icon="person_off" title="Akun belum terhubung data penghuni" text="Hubungi SPV."/>
    @elseif($habits->isEmpty())
      <x-asrama.empty icon="playlist_remove" title="Belum ada habit aktif" text="SPV belum menambahkan daftar habit."/>
    @else
    <form method="POST" action="{{ route('app.habit.store') }}" class="flex flex-col gap-2">
      @csrf <input type="hidden" name="tanggal" value="{{ $date->toDateString() }}">
      @error('tanggal')<p class="text-clay text-body-sm">{{ $message }}</p>@enderror
      @foreach($habits as $h)
        @php $log = $logs->get($h->id); $t = $targets->get($h->id); $val = $log?->value ?? 0; @endphp
        <div class="flex items-center gap-3 p-3 rounded-xl bg-surface-container-low min-h-14">
          <div class="flex-1 min-w-0">
            <p class="text-label-lg">{{ $h->name }}</p>
            <p class="text-body-sm text-on-surface-variant">{{ $t ? ($t->label ?: 'Target '.rtrim(rtrim($t->target_value, '0'), '.').($h->unit ? ' '.$h->unit : '').' / '.$t->target_period) : 'Target belum diatur' }}</p>
          </div>
          @if($h->type === 'boolean')
            <label class="relative inline-flex w-12 h-12 items-center justify-center cursor-pointer">
              <input type="checkbox" name="nilai[{{ $h->id }}]" value="1" @checked($val > 0) class="peer sr-only"><span class="w-7 h-7 rounded-lg border-2 border-outline peer-checked:bg-primary-container peer-checked:border-primary-container peer-focus-visible:ring-4 ring-secondary-container flex items-center justify-center text-white"><span class="material-symbols-outlined text-[20px] opacity-0 peer-checked:opacity-100"></span></span>
              <span class="absolute material-symbols-outlined text-white text-[20px] pointer-events-none hidden peer-checked:inline">check</span>
              <span class="sr-only">{{ $h->name }}</span>
            </label>
          @else
            <div class="flex items-center gap-1"><input type="number" inputmode="numeric" step="1" min="0" max="{{ (int) ($h->max_value ?? 1000) }}" name="nilai[{{ $h->id }}]" value="{{ (int) round((float) $val) }}" aria-label="{{ $h->name }}" class="h-12 w-20 rounded-xl border border-outline-variant bg-surface-container-lowest text-center text-body-lg"><span class="text-body-sm text-on-surface-variant w-10 truncate">{{ $h->unit }}</span></div>
          @endif
        </div>
      @endforeach
      <x-asrama.button type="submit" data-loading variant="primary" icon="save" class="mt-2 w-full">Simpan</x-asrama.button>
    </form>
    @endif
  </x-asrama.card>

  <x-asrama.card title="Rekap Bulanan" icon="calendar_month" class="w-full">
    <form method="GET" class="flex items-end gap-2">
      <input type="hidden" name="tanggal" value="{{ $date->toDateString() }}">
      <div class="flex-1"><label for="bln" class="text-label-md text-on-surface-variant">Bulan</label>
        <input id="bln" type="month" name="bulan" value="{{ $month->format('Y-m') }}" max="{{ $today->format('Y-m') }}" onchange="this.form.submit()" class="h-12 w-full rounded-xl border border-outline-variant bg-surface-container-lowest px-3"></div>
    </form>
    <div class="grid grid-cols-2 gap-2">
      <div class="rounded-xl bg-surface-container-low p-3"><p class="text-body-sm text-on-surface-variant">Rata-rata tuntas</p><p class="text-headline-md text-primary-container">{{ $avg }}%</p></div>
      <div class="rounded-xl bg-surface-container-low p-3"><p class="text-body-sm text-on-surface-variant">Hari ≥80%</p><p class="text-headline-md text-primary-container">{{ $daysFull }} <span class="text-body-sm font-normal">hari</span></p></div>
    </div>
    <div class="h-2.5 rounded-full bg-surface-container overflow-hidden" role="progressbar" aria-valuenow="{{ $avg }}" aria-valuemin="0" aria-valuemax="100"><div class="h-full bg-secondary-container rounded-full" style="width: {{ $avg }}%"></div></div>
    <p class="text-label-md uppercase text-on-surface-variant">{{ $month->translatedFormat('F Y') }}</p>
    <x-asrama.heatmap :month="$month" :map="$map"/>
  </x-asrama.card>
</div>
@endsection
