@extends('asrama.layouts.app')
@section('title', 'Kelola Penghuni')
@section('content')
<x-asrama.card>
  <form method="GET" class="grid grid-cols-2 lg:grid-cols-5 gap-2 items-end">
    <div class="col-span-2"><label class="text-label-md text-on-surface-variant" for="q">Cari</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Nama, kampus, username" class="h-12 w-full rounded-xl border border-outline-variant px-3 bg-surface-container-lowest"></div>
    <div><label class="text-label-md text-on-surface-variant" for="s">Status</label><select id="s" name="status" class="h-12 w-full rounded-xl border border-outline-variant px-2 bg-surface-container-lowest"><option value="">Semua</option><option value="aktif" @selected(request('status')=='aktif')>Aktif</option><option value="keluar" @selected(request('status')=='keluar')>Keluar/Lulus</option></select></div>
    <div><label class="text-label-md text-on-surface-variant" for="k">Kamar</label><select id="k" name="kamar" class="h-12 w-full rounded-xl border border-outline-variant px-2 bg-surface-container-lowest"><option value="">Semua</option>@foreach($rooms as $r)<option value="{{ $r->id }}" @selected(request('kamar')==$r->id)>{{ $r->room_number }}</option>@endforeach</select></div>
    <x-asrama.button type="submit" icon="search">Cari</x-asrama.button>
  </form>
  <x-asrama.button variant="accent" :href="route('spv.penghuni.create')" icon="person_add">Tambah Penghuni</x-asrama.button>
</x-asrama.card>
<x-asrama.card :title="$residents->total().' Penghuni'" icon="groups">
  @forelse($residents as $r)
    <div class="flex items-center gap-3 p-3 rounded-xl bg-surface-container-low">
      <div class="w-10 h-10 shrink-0 rounded-full bg-primary-container text-white flex items-center justify-center text-label-lg">{{ Str::upper(Str::substr($r->full_name,0,1)) }}</div>
      <div class="flex-1 min-w-0"><p class="text-label-lg truncate">{{ $r->full_name }}</p><p class="text-body-sm text-on-surface-variant truncate">{{ $r->user->username }} · Kamar {{ $r->room?->room_number ?? '-' }} · {{ $r->campus }}</p></div>
      <x-asrama.badge :tone="$r->status==='aktif' ? 'ok' : 'neutral'">{{ $r->status==='aktif' ? 'Aktif' : 'Keluar' }}</x-asrama.badge>
      <a href="{{ route('spv.penghuni.edit', $r) }}" aria-label="Edit {{ $r->full_name }}" class="w-11 h-11 flex items-center justify-center rounded-full hover:bg-surface-container"><span class="material-symbols-outlined">edit</span></a>
      <form method="POST" action="{{ route('spv.penghuni.toggle', $r) }}" @if($r->status==='aktif') data-confirm="Nonaktifkan {{ $r->full_name }} (sudah lulus/keluar)? Akun tidak bisa login, riwayat tetap tersimpan." @endif>@csrf
        <button aria-label="{{ $r->status==='aktif' ? 'Nonaktifkan' : 'Aktifkan' }} {{ $r->full_name }}" class="w-11 h-11 flex items-center justify-center rounded-full hover:bg-surface-container {{ $r->status==='aktif' ? 'text-clay' : 'text-pine' }}"><span class="material-symbols-outlined">{{ $r->status==='aktif' ? 'school' : 'restore' }}</span></button></form>
    </div>
  @empty <x-asrama.empty icon="person_search" title="Belum ada penghuni" text="Tambahkan penghuni atau ubah filter pencarian."/> @endforelse
  {{ $residents->links() }}
</x-asrama.card>
@endsection
