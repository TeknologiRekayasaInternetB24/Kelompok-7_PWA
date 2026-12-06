@extends('asrama.layouts.app')
@section('title', 'Pengaturan Habit')
@section('content')
<div class="grid gap-4 lg:grid-cols-3 items-start">
<div class="lg:col-span-2 flex flex-col gap-4">
@forelse($habits as $h)
  <x-asrama.card>
    <details>
      <summary class="min-h-12 flex items-center gap-2 cursor-pointer list-none">
        <div class="flex-1 min-w-0"><p class="text-title-md truncate">{{ $h->name }}</p>
          <p class="text-body-sm text-on-surface-variant">{{ $h->type === 'count' ? 'Angka'.($h->unit ? ' ('.$h->unit.')' : '') : 'Ya/Tidak' }} · urutan {{ $h->sort_order }}</p></div>
        <x-asrama.badge :tone="$h->is_active ? 'ok' : 'neutral'">{{ $h->is_active ? 'Aktif' : 'Nonaktif' }}</x-asrama.badge><span class="material-symbols-outlined">expand_more</span>
      </summary>
      <div class="pt-3 flex flex-col gap-4">
        <form method="POST" action="{{ route('spv.habit.update', $h) }}" class="grid gap-3 md:grid-cols-2">@csrf @method('PUT')
          @include('asrama.spv.partials.habit-fields', ['h' => $h])
          <x-asrama.button type="submit" data-loading icon="save" class="md:col-span-2">Simpan habit</x-asrama.button></form>
        <div class="border-t border-outline-variant/40 pt-3"><p class="text-label-lg mb-2">Target</p>
          @forelse($h->targets as $t)<p class="text-body-md py-0.5">Mulai {{ $t->effective_from->format('d/m/Y') }}: <b>{{ rtrim(rtrim($t->target_value,'0'),'.') }}</b> / {{ $t->target_period }} {{ $t->label ? '· '.$t->label : '' }}</p>
          @empty <p class="text-body-sm text-on-surface-variant">Belum ada target.</p> @endforelse
          <form method="POST" action="{{ route('spv.habit.target', $h) }}" class="grid grid-cols-2 gap-2 mt-3">@csrf
            <input type="date" name="effective_from" required aria-label="Berlaku mulai" class="h-12 rounded-xl border border-outline-variant px-3">
            <input type="number" step="0.5" min="0" name="target_value" required placeholder="Nilai target" aria-label="Nilai target" class="h-12 rounded-xl border border-outline-variant px-3">
            <select name="target_period" aria-label="Periode" class="h-12 rounded-xl border border-outline-variant px-2"><option value="harian">Harian</option><option value="mingguan">Mingguan</option></select>
            <input name="label" placeholder="Label (opsional)" aria-label="Label" class="h-12 rounded-xl border border-outline-variant px-3">
            <x-asrama.button type="submit" variant="soft" icon="add" class="col-span-2">Tambah / ubah target</x-asrama.button></form></div>
      </div>
    </details>
  </x-asrama.card>
@empty
  <x-asrama.card><x-asrama.empty icon="playlist_add" title="Belum ada habit" text="Tambahkan habit pertama di formulir."/></x-asrama.card>
@endforelse
</div>
<x-asrama.card title="Tambah Habit" icon="add_circle">
  <form method="POST" action="{{ route('spv.habit.store') }}" class="grid gap-3">@csrf
    @include('asrama.spv.partials.habit-fields', ['h' => null])
    <x-asrama.button type="submit" data-loading variant="accent" icon="add">Tambah</x-asrama.button></form>
  <p class="text-body-sm text-on-surface-variant">Habit tidak dihapus agar riwayat aman; nonaktifkan saja.</p>
</x-asrama.card>
</div>
@endsection
