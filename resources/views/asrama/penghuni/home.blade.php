@extends('asrama.layouts.app')
@section('title', 'Home')
@section('content')
@php $total = $habits->count(); $pct = $total ? round($myDone * 100 / $total) : 0; @endphp
<div class="lg:grid lg:grid-cols-2 lg:gap-4 flex flex-col gap-4">
  <x-asrama.card class="lg:col-span-2 relative overflow-hidden">
    <div class="flex items-center justify-between gap-2 flex-wrap">
      <x-asrama.badge tone="warn"><span class="material-symbols-outlined text-[13px]">calendar_today</span>{{ $today->translatedFormat('l, d F Y') }}</x-asrama.badge>
      @if($resident?->room)<x-asrama.badge><span class="material-symbols-outlined text-[14px]">meeting_room</span>Kamar {{ $resident->room->room_number }}</x-asrama.badge>@endif
    </div>
    <h2 class="text-headline-md text-primary-container leading-tight">Assalamu'alaikum, {{ $resident?->full_name ?? auth()->user()->name }}</h2>
    <p class="text-body-sm text-on-surface-variant">Semoga harimu penuh berkah dan produktif.</p>
    @unless($resident)<p class="text-body-md text-clay font-medium">Akun Anda belum terhubung dengan data penghuni. Hubungi SPV.</p>@endunless
  </x-asrama.card>

  <x-asrama.card dark title="Amal Yaumi Saya" icon="verified">
    <x-slot:action><span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container text-label-sm">{{ $pct }}% Tuntas</span></x-slot:action>
    @if($total === 0)
      <p class="text-body-md text-white/80">Belum ada daftar habit aktif.</p>
    @else
    <div class="flex items-center gap-4">
      <div class="relative w-16 h-16 shrink-0 flex items-center justify-center">
        <svg class="w-16 h-16 -rotate-90" viewBox="0 0 36 36" aria-hidden="true"><circle cx="18" cy="18" r="15.9155" fill="none" stroke="rgba(255,255,255,.2)" stroke-width="3.5"/><circle cx="18" cy="18" r="15.9155" fill="none" stroke="#FEBA44" stroke-width="3.8" stroke-linecap="round" stroke-dasharray="{{ $pct }}, 100"/></svg>
        <span class="absolute text-headline-sm font-bold">{{ $myDone }}<span class="text-body-sm text-white/70 font-normal">/{{ $total }}</span></span>
      </div>
      <div class="min-w-0"><p class="text-label-lg">{{ $myLogs->count() }} dari {{ $total }} habit tercatat hari ini</p>
        <p class="text-body-sm text-white/80">{{ $myDone }} habit memenuhi target.</p></div>
    </div>
    @endif
    <x-asrama.button variant="accent" :href="route('app.habit')" icon="arrow_forward" class="self-start">Isi Daily Habit</x-asrama.button>
  </x-asrama.card>

  <x-asrama.card title="Petugas Piket Hari Ini" icon="cleaning_services">
    @forelse($piketHariIni as $p)
      <div class="flex items-center gap-3 p-2.5 rounded-xl bg-surface-container-low">
        <div class="w-9 h-9 shrink-0 rounded-full bg-primary-container text-white flex items-center justify-center text-label-sm">{{ Str::of($p->resident->full_name)->explode(' ')->take(2)->map(fn($w)=>Str::upper(Str::substr($w,0,1)))->implode('') }}</div>
        <div class="min-w-0 flex-1"><p class="text-label-lg truncate">{{ $p->resident->full_name }}</p><p class="text-body-sm text-on-surface-variant truncate">{{ $p->task->name }}</p></div>
        <x-asrama.badge :tone="$p->status === 'selesai' ? 'ok' : ($p->status === 'terlewat' ? 'bad' : 'warn')">{{ ['selesai'=>'Sudah','terlewat'=>'Terlewat','dijadwalkan'=>'Belum'][$p->status] }}</x-asrama.badge>
      </div>
    @empty
      <x-asrama.empty icon="event_busy" title="Tidak ada jadwal piket hari ini"/>
    @endforelse
  </x-asrama.card>

  <x-asrama.card title="Belum Piket Hari Ini" icon="pending_actions">
    @forelse($belumPiket as $p)
      <div class="flex items-center justify-between gap-2 py-1"><span class="text-body-md truncate">{{ $p->resident->full_name }}</span><x-asrama.badge tone="bad">{{ $p->task->name }}</x-asrama.badge></div>
    @empty
      <x-asrama.empty icon="task_alt" title="Semua petugas sudah piket" text="Atau belum ada jadwal hari ini."/>
    @endforelse
  </x-asrama.card>

  <x-asrama.card title="Belum Isi Daily Habit Hari Ini" icon="person_search">
    <x-slot:action><x-asrama.badge tone="bad">{{ $belumHabit->count() }} orang</x-asrama.badge></x-slot:action>
    <div class="flex flex-col divide-y divide-outline-variant/40 max-h-72 overflow-y-auto">
    @forelse($belumHabit as $r)
      <div class="flex items-center justify-between py-2 gap-2"><span class="text-body-md truncate">{{ $r->full_name }}</span><span class="text-body-sm text-on-surface-variant shrink-0">{{ $r->room?->room_number ?? '-' }}</span></div>
    @empty
      <x-asrama.empty icon="celebration" title="Semua sudah mengisi"/>
    @endforelse
    </div>
  </x-asrama.card>

  <x-asrama.card title="Rekap Habit Belum Terpenuhi" icon="insights">
    <div x-data class="flex flex-col gap-3">
      @foreach(['Pekan ini' => $week, 'Bulan ini' => $month] as $label => $rows)
        <div>
          <p class="text-label-md text-on-surface-variant uppercase mb-1.5">{{ $label }}</p>
          @forelse($rows as $r)
            <div class="flex items-center gap-2 py-1">
              <span class="text-body-md flex-1 min-w-0 truncate">{{ $r['habit']->name }}</span>
              <span class="text-label-md text-on-surface-variant">{{ $r['done'] }}/{{ $r['expected'] }}{{ $r['weekly'] ? ' pekan' : ' hari' }}</span>
            </div>
          @empty
            <p class="text-body-md text-pine">Semua target terpenuhi.</p>
          @endforelse
        </div>
      @endforeach
    </div>
  </x-asrama.card>
</div>
@endsection
