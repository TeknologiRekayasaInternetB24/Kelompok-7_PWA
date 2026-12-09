@extends('asrama.layouts.app')
@section('title', 'Dashboard SPV')
@section('content')
@if(($pendingResets ?? 0) > 0)
  <a href="{{ route('spv.penghuni') }}" class="rounded-2xl bg-secondary-container text-on-secondary-container px-4 py-3 flex items-center justify-between gap-3 shadow-sm">
    <div class="flex items-center gap-2.5">
      <span class="material-symbols-outlined">lock_reset</span>
      <span class="text-label-lg">{{ $pendingResets }} permintaan reset kata sandi penghuni menunggu ditindaklanjuti.</span>
    </div>
    <span class="material-symbols-outlined">arrow_forward</span>
  </a>
@endif
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
  @php $stats = [
    ['Kepatuhan hari ini', $compliance.'%', 'trending_up', 'bg-primary-container text-white'],
    ['Belum isi habit', $belumHabit->count(), 'person_search', 'bg-tertiary-fixed text-on-tertiary-fixed-variant'],
    ['Laporan menunggu verifikasi', 'Belum tersedia', 'hourglass_top', 'bg-surface-container-lowest text-on-surface-variant'],
    ['Piket hari ini', $piket->count(), 'cleaning_services', 'bg-secondary-fixed text-on-secondary-fixed'],
  ]; @endphp
  @foreach($stats as [$l,$v,$i,$c])
    <div class="rounded-2xl p-4 flex flex-col gap-1 min-w-0 {{ $c }}"><span class="material-symbols-outlined">{{ $i }}</span>
      <p class="{{ is_numeric($v) || str_ends_with((string)$v,'%') ? 'text-headline-lg' : 'text-title-md' }} leading-tight">{{ $v }}</p><p class="text-body-sm opacity-80">{{ $l }}</p></div>
  @endforeach
</div>

<x-asrama.card title="Grafik Kepatuhan Habit" icon="bar_chart">
  <p class="text-body-sm text-on-surface-variant -mt-1">Persentase penghuni aktif ({{ $active }}) yang mengisi habit.</p>
  <div class="grid gap-5 lg:grid-cols-3">
  @foreach($charts as $name => $data)
    <div><p class="text-label-md uppercase text-on-surface-variant mb-2">{{ $name }}</p>
      <div class="flex items-end gap-1.5 h-32" role="img" aria-label="Grafik {{ $name }}">
        @foreach($data as $d)
          <div class="flex-1 flex flex-col items-center justify-end h-full min-w-0">
            <span class="text-[10px] text-on-surface-variant">{{ $d['pct'] }}</span>
            <div class="w-full rounded-t-md bg-primary-container" style="height: {{ max(2, $d['pct']) }}%"></div>
          </div>
        @endforeach
      </div>
      <div class="flex gap-1.5 mt-1">@foreach($data as $d)<span class="flex-1 text-center text-[10px] text-on-surface-variant truncate">{{ $d['label'] }}</span>@endforeach</div>
    </div>
  @endforeach
  </div>
</x-asrama.card>

<div class="grid gap-4 lg:grid-cols-2 items-start">
  <x-asrama.card title="Belum Isi Habit Hari Ini" icon="person_search">
    <div class="flex flex-col divide-y divide-outline-variant/40 max-h-80 overflow-y-auto">
    @forelse($belumHabit as $r)
      <div class="flex justify-between gap-2 py-2"><span class="text-body-md truncate">{{ $r->full_name }}</span><span class="text-body-sm text-on-surface-variant">{{ $r->room?->room_number ?? '-' }}</span></div>
    @empty <x-asrama.empty icon="celebration" title="Semua sudah mengisi"/> @endforelse
    </div>
  </x-asrama.card>
  <x-asrama.card title="Piket Hari Ini" icon="cleaning_services">
    @forelse($piket as $p)
      <div class="flex items-center gap-2 py-1.5"><div class="flex-1 min-w-0"><p class="text-label-lg truncate">{{ $p->resident->full_name }}</p><p class="text-body-sm text-on-surface-variant truncate">{{ $p->task->name }} · {{ $p->photos->count() }} foto</p></div>
        <x-asrama.badge :tone="['selesai'=>'ok','terlewat'=>'bad','dijadwalkan'=>'warn'][$p->status]">{{ ['selesai'=>'Terkirim','terlewat'=>'Terlewat','dijadwalkan'=>'Belum'][$p->status] }}</x-asrama.badge></div>
    @empty <x-asrama.empty icon="event_busy" title="Tidak ada jadwal piket hari ini"/> @endforelse
  </x-asrama.card>
</div>
@endsection
