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
        <div class="flex items-center justify-between gap-2 rounded-xl bg-surface-container-low px-3 py-2">
          <span class="text-body-sm text-on-surface-variant">Posisi urutan saat ini: <b>#{{ $h->sort_order }}</b></span>
          <div class="flex items-center gap-1.5">
            <form method="POST" action="{{ route('spv.habit.move', $h) }}">@csrf
              <input type="hidden" name="direction" value="up">
              <button type="submit" @disabled($loop->first) aria-label="Geser naik {{ $h->name }}" class="h-9 px-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest text-label-sm flex items-center gap-1 disabled:opacity-40 disabled:cursor-not-allowed hover:bg-surface-container">
                <span class="material-symbols-outlined text-[16px]">arrow_upward</span>Naik
              </button>
            </form>
            <form method="POST" action="{{ route('spv.habit.move', $h) }}">@csrf
              <input type="hidden" name="direction" value="down">
              <button type="submit" @disabled($loop->last) aria-label="Geser turun {{ $h->name }}" class="h-9 px-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest text-label-sm flex items-center gap-1 disabled:opacity-40 disabled:cursor-not-allowed hover:bg-surface-container">
                <span class="material-symbols-outlined text-[16px]">arrow_downward</span>Turun
              </button>
            </form>
          </div>
        </div>
        <form method="POST" action="{{ route('spv.habit.update', $h) }}" class="grid gap-3 md:grid-cols-2">@csrf @method('PUT')
          @include('asrama.spv.partials.habit-fields', ['h' => $h])
          <x-asrama.button type="submit" data-loading icon="save" class="md:col-span-2">Simpan habit</x-asrama.button></form>
        <div class="border-t border-outline-variant/40 pt-3"><p class="text-label-lg mb-1">Target</p>
          <p class="text-body-sm text-on-surface-variant mb-2">Target terbaru dengan tanggal mulai ≤ hari ini yang tampil di halaman santri.</p>
          <div class="flex flex-col gap-2">
          @forelse($h->targets as $t)
            <div class="rounded-xl bg-surface-container-low p-2.5">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-body-md">
                  Mulai {{ $t->effective_from->format('d/m/Y') }}: <b>{{ rtrim(rtrim($t->target_value,'0'),'.') }}</b> / {{ $t->target_period }} {{ $t->label ? '· '.$t->label : '' }}
                  @if(in_array($t->id, $activeTargetIds ?? [], true))
                    <x-asrama.badge tone="ok" class="ml-1">Berlaku sekarang</x-asrama.badge>
                  @endif
                </p>
                <form method="POST" action="{{ route('spv.habit.target.destroy', [$h, $t]) }}" onsubmit="return confirm('Hapus target mulai {{ $t->effective_from->format('d/m/Y') }}?')">@csrf @method('DELETE')
                  <button type="submit" class="text-body-sm text-clay hover:underline px-2 py-1">Hapus</button>
                </form>
              </div>
              <details class="mt-1">
                <summary class="text-body-sm text-primary-container cursor-pointer select-none">Ubah target ini</summary>
                <form method="POST" action="{{ route('spv.habit.target.update', [$h, $t]) }}" class="grid grid-cols-2 gap-2 mt-2">@csrf @method('PUT')
                  <input type="date" name="effective_from" value="{{ $t->effective_from->toDateString() }}" required aria-label="Berlaku mulai" class="h-11 rounded-xl border border-outline-variant bg-surface-container-lowest px-3">
                  <input type="number" step="0.5" min="0" name="target_value" value="{{ rtrim(rtrim($t->target_value,'0'),'.') }}" required placeholder="Nilai target" aria-label="Nilai target" class="h-11 rounded-xl border border-outline-variant bg-surface-container-lowest px-3">
                  <select name="target_period" aria-label="Periode" class="h-11 rounded-xl border border-outline-variant bg-surface-container-lowest px-2"><option value="harian" @selected($t->target_period === 'harian')>Harian</option><option value="mingguan" @selected($t->target_period === 'mingguan')>Mingguan</option></select>
                  <input name="label" value="{{ $t->label }}" placeholder="Label (opsional)" aria-label="Label" class="h-11 rounded-xl border border-outline-variant bg-surface-container-lowest px-3">
                  <x-asrama.button type="submit" variant="soft" icon="save" class="col-span-2">Simpan perubahan target</x-asrama.button>
                </form>
              </details>
            </div>
          @empty
            <p class="text-body-sm text-on-surface-variant">Belum ada target.</p>
          @endforelse
          </div>
          <form method="POST" action="{{ route('spv.habit.target', $h) }}" class="grid grid-cols-2 gap-2 mt-3">@csrf
            <input type="date" name="effective_from" value="{{ $todayDate ?? now()->timezone('Asia/Jakarta')->toDateString() }}" required aria-label="Berlaku mulai" class="h-12 rounded-xl border border-outline-variant px-3">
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
