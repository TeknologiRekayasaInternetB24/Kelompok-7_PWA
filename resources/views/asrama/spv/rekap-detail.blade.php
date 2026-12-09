@extends('asrama.layouts.app')
@section('title', 'Detail Rekap')
@section('content')
<a href="{{ route('spv.rekap') }}" class="inline-flex items-center gap-1 text-label-lg text-primary-container min-h-11"><span class="material-symbols-outlined">arrow_back</span>Kembali</a>
<div class="grid gap-4 lg:grid-cols-2 items-start">
<x-asrama.card :title="$resident->full_name" icon="person">
  <p class="text-body-md text-on-surface-variant -mt-2">Kamar {{ $resident->room?->room_number ?? '-' }} · {{ $resident->campus }}</p>
  <form method="GET"><label class="text-label-md text-on-surface-variant" for="b">Bulan</label>
    <input id="b" type="month" name="bulan" value="{{ $month->format('Y-m') }}" onchange="this.form.submit()" class="h-12 w-full rounded-xl border border-outline-variant px-3 bg-surface-container-lowest"></form>
  <x-asrama.heatmap :month="$month" :map="$map"/>
</x-asrama.card>
<x-asrama.card title="Habit Belum Terpenuhi" icon="insights">
  @foreach(['Pekan ini' => $unmetWeek, 'Bulan ini' => $unmetMonth] as $l => $rows)
    <p class="text-label-md uppercase text-on-surface-variant">{{ $l }}</p>
    @forelse($rows as $r)<div class="flex justify-between gap-2 py-1"><span class="text-body-md truncate">{{ $r['habit']->name }}</span><span class="text-label-md text-on-surface-variant">{{ $r['done'] }}/{{ $r['expected'] }}</span></div>
    @empty <p class="text-body-md text-pine">Semua target terpenuhi.</p> @endforelse
  @endforeach
</x-asrama.card>
</div>
@endsection
