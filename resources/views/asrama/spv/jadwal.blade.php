@extends('asrama.layouts.app')
@section('title', 'Kelola Jadwal Piket')
@section('content')
@php $err = $errors->any(); @endphp
<div class="grid gap-4 lg:grid-cols-5 items-start">
<div class="lg:col-span-3 flex flex-col gap-4">
  <x-asrama.card>
    <form method="GET" class="flex gap-2 items-end">
      <div class="flex-1"><label class="text-label-md text-on-surface-variant" for="t">Tanggal</label><input id="t" type="date" name="tanggal" value="{{ $date->toDateString() }}" onchange="this.form.submit()" class="h-12 w-full rounded-xl border border-outline-variant px-3 bg-surface-container-lowest"></div>
    </form>
  </x-asrama.card>
  <x-asrama.card :title="'Jadwal '.$date->translatedFormat('l, d F Y')" icon="event">
    @forelse($list as $s)
      <details class="rounded-xl bg-surface-container-low px-3">
        <summary class="min-h-14 flex items-center gap-2 cursor-pointer list-none">
          <div class="flex-1 min-w-0"><p class="text-label-lg truncate">{{ $s->resident->full_name }}</p><p class="text-body-sm text-on-surface-variant truncate">{{ $s->task->name }}</p></div>
          <x-asrama.badge :tone="['selesai'=>'ok','terlewat'=>'bad','dijadwalkan'=>'warn'][$s->status]">{{ ['selesai'=>'Terkirim','terlewat'=>'Terlewat','dijadwalkan'=>'Dijadwalkan'][$s->status] }}</x-asrama.badge>
          <span class="material-symbols-outlined">expand_more</span></summary>
        <div class="pb-3 flex flex-col gap-2">
          <form method="POST" action="{{ route('spv.jadwal.update', $s) }}" class="grid gap-2">@csrf @method('PUT')
            @include('asrama.spv.partials.jadwal-fields', ['s' => $s])
            <x-asrama.button type="submit" data-loading variant="primary" icon="save">Simpan perubahan</x-asrama.button></form>
          <form method="POST" action="{{ route('spv.jadwal.destroy', $s) }}" data-confirm="Hapus jadwal piket {{ $s->resident->full_name }}?">@csrf @method('DELETE')
            <x-asrama.button type="submit" variant="danger" icon="delete" class="w-full">Hapus jadwal</x-asrama.button></form>
        </div>
      </details>
    @empty <x-asrama.empty icon="event_busy" title="Belum ada jadwal" text="Tambahkan petugas piket di formulir."/> @endforelse
  </x-asrama.card>
</div>
<x-asrama.card title="Tambah Jadwal" icon="add_circle" class="lg:col-span-2">
  @if($tasks->isEmpty())<p class="text-body-md text-clay">Belum ada daftar tugas piket (duty_tasks). Tambahkan lewat panel /admin.</p>@endif
  <form method="POST" action="{{ route('spv.jadwal.store') }}" class="grid gap-3">@csrf
    @include('asrama.spv.partials.jadwal-fields', ['s' => null])
    <x-asrama.button type="submit" data-loading variant="accent" icon="add">Tambah</x-asrama.button>
  </form>
</x-asrama.card>
</div>
@endsection
