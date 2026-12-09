@extends('asrama.layouts.app')
@section('title', 'Kelola Kamar')
@section('content')
<x-asrama.card>
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
      <p class="text-title-md text-primary-container">Daftar & Pengelolaan Kamar Asrama</p>
      <p class="text-body-sm text-on-surface-variant">Atur kapasitas, status perbaikan, catatan, serta penempatan penghuni tiap kamar. Penambahan nomor kamar baru dilakukan melalui panel Admin.</p>
    </div>
    <div class="flex items-center gap-2 shrink-0">
      <x-asrama.badge tone="ok">{{ $rooms->filter(fn ($r) => $r->availability === 'tersedia')->count() }} Tersedia</x-asrama.badge>
      <x-asrama.badge tone="warn">{{ $rooms->filter(fn ($r) => $r->availability === 'penuh')->count() }} Penuh</x-asrama.badge>
      <x-asrama.badge tone="bad">{{ $rooms->filter(fn ($r) => $r->availability === 'perbaikan')->count() }} Perbaikan</x-asrama.badge>
    </div>
  </div>
</x-asrama.card>

@if($rooms->isEmpty())
  <x-asrama.card>
    <x-asrama.empty icon="meeting_room" title="Belum ada data kamar" text="Tambahkan nomor kamar baru terlebih dahulu melalui panel Admin (/admin/rooms), lalu kelola dari halaman ini."/>
  </x-asrama.card>
@else
  <div class="grid gap-4 md:grid-cols-2">
    @foreach($rooms as $room)
      @php
        $occupied = $room->activeResidents->count();
        $avail = $room->availability;
        $tone = ['tersedia' => 'ok', 'penuh' => 'warn', 'perbaikan' => 'bad'][$avail] ?? 'neutral';
        $label = ['tersedia' => 'Tersedia', 'penuh' => 'Penuh', 'perbaikan' => 'Perbaikan'][$avail] ?? $avail;
      @endphp
      <x-asrama.card>
        <div class="flex items-start justify-between gap-3">
          <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-primary-container text-white flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined">meeting_room</span>
            </div>
            <div>
              <h2 class="text-title-md text-primary-container">Kamar {{ $room->room_number }}</h2>
              <p class="text-body-sm text-on-surface-variant">Terisi {{ $occupied }} / {{ $room->capacity }} penghuni</p>
            </div>
          </div>
          <x-asrama.badge :tone="$tone">{{ $label }}</x-asrama.badge>
        </div>

        @if($room->notes)
          <p class="text-body-sm text-on-surface-variant bg-surface-container-low rounded-xl px-3 py-2">{{ $room->notes }}</p>
        @endif

        {{-- Daftar penghuni di kamar ini --}}
        <div class="flex flex-col gap-1.5">
          <p class="text-label-md text-on-surface-variant">Penghuni Kamar</p>
          @forelse($room->activeResidents as $res)
            <div class="flex items-center justify-between gap-2 rounded-xl bg-surface-container-low px-3 py-2">
              <div class="min-w-0">
                <p class="text-label-lg truncate">{{ $res->full_name }}</p>
                <p class="text-body-sm text-on-surface-variant truncate">{{ $res->campus }} · {{ $res->batch_year }}</p>
              </div>
              <form method="POST" action="{{ route('spv.kamar.remove', [$room, $res]) }}" data-confirm="Keluarkan {{ $res->full_name }} dari Kamar {{ $room->room_number }}?">
                @csrf
                @method('DELETE')
                <button type="submit" aria-label="Keluarkan {{ $res->full_name }}" class="w-9 h-9 rounded-full hover:bg-surface-container text-clay flex items-center justify-center">
                  <span class="material-symbols-outlined text-[18px]">person_remove</span>
                </button>
              </form>
            </div>
          @empty
            <p class="text-body-sm text-on-surface-variant italic">Belum ada penghuni di kamar ini.</p>
          @endforelse

          @if(! $room->is_under_maintenance && $occupied < $room->capacity && $unassignedResidents->isNotEmpty())
            <form method="POST" action="{{ route('spv.kamar.assign', $room) }}" class="flex gap-2 mt-1">
              @csrf
              <select name="resident_id" required aria-label="Pilih penghuni tanpa kamar" class="flex-1 h-11 rounded-xl border border-outline-variant px-3 bg-surface-container-lowest text-body-md">
                <option value="">+ Tempatkan penghuni belum berkamar...</option>
                @foreach($unassignedResidents as $uRes)
                  <option value="{{ $uRes->id }}">{{ $uRes->full_name }} ({{ $uRes->campus }})</option>
                @endforeach
              </select>
              <x-asrama.button type="submit" variant="soft" icon="person_add">Tambah</x-asrama.button>
            </form>
          @endif
        </div>

        {{-- Pengaturan kamar --}}
        <details class="border-t border-outline-variant/40 pt-2">
          <summary class="min-h-10 flex items-center justify-between cursor-pointer list-none text-label-lg text-primary-container">
            <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]">tune</span>Pengaturan Kamar</span>
            <span class="material-symbols-outlined">expand_more</span>
          </summary>
          <form method="POST" action="{{ route('spv.kamar.update', $room) }}" class="grid gap-3 pt-3">
            @csrf
            @method('PUT')
            <x-asrama.input label="Kapasitas (tempat tidur)" name="capacity" type="number" min="1" max="50" inputmode="numeric" :value="$room->capacity" required/>
            <x-asrama.input label="Catatan kamar (opsional)" name="notes" :value="$room->notes" placeholder="mis. Lantai 1 dekat musholla"/>
            <label class="flex items-center gap-3 min-h-11 text-body-md">
              <input type="checkbox" name="is_under_maintenance" value="1" @checked($room->is_under_maintenance) class="w-5 h-5 accent-primary-container">
              Sedang dalam perbaikan (maintenance)
            </label>
            <x-asrama.button type="submit" data-loading variant="primary" icon="save">Simpan Kamar</x-asrama.button>
          </form>
        </details>
      </x-asrama.card>
    @endforeach
  </div>
@endif
@endsection
