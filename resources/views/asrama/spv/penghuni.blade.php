@extends('asrama.layouts.app')
@section('title', 'Kelola Penghuni')
@section('content')
@if(($resetRequests ?? collect())->isNotEmpty())
<x-asrama.card :title="'Permintaan Reset Kata Sandi ('.$resetRequests->count().')'" icon="lock_reset">
  <p class="text-body-sm text-on-surface-variant -mt-1">Tetapkan kata sandi baru lalu berikan kepada penghuni yang bersangkutan.</p>
  <div class="flex flex-col gap-3">
    @foreach($resetRequests as $req)
      <div class="rounded-xl bg-secondary-fixed/50 border border-secondary-container p-3 flex flex-col gap-2.5">
        <div class="flex items-start justify-between gap-2">
          <div class="min-w-0">
            <p class="text-label-lg text-primary-container truncate">{{ $req->user->resident?->full_name ?? $req->user->name }}</p>
            <p class="text-body-sm text-on-surface-variant truncate">
              {{ $req->user->username }}
              · Kamar {{ $req->user->resident?->room?->room_number ?? '-' }}
              · {{ $req->updated_at->timezone('Asia/Jakarta')->format('d M H:i') }} WIB
            </p>
            @if($req->note)
              <p class="text-body-sm text-on-surface mt-1">Catatan: <span class="font-medium">{{ $req->note }}</span></p>
            @endif
          </div>
          <form method="POST" action="{{ route('spv.penghuni.reset.dismiss', $req) }}" data-confirm="Tutup permintaan reset sandi dari {{ $req->user->name }}?">
            @csrf
            <button type="submit" class="h-9 px-3 rounded-lg bg-surface-container text-on-surface-variant text-label-sm hover:bg-surface-container-high">Tutup</button>
          </form>
        </div>
        <form method="POST" action="{{ route('spv.penghuni.reset.resolve', $req) }}" class="flex flex-col sm:flex-row gap-2">
          @csrf
          <input type="password" name="password" required minlength="8" placeholder="Kata sandi baru (min. 8 karakter)" autocomplete="new-password" class="flex-1 h-11 rounded-xl border border-outline-variant bg-surface-container-lowest px-3 text-body-md">
          <x-asrama.button type="submit" data-loading variant="primary" icon="check">Reset Sandi</x-asrama.button>
        </form>
      </div>
    @endforeach
  </div>
  @error('password')<p class="text-body-sm text-clay font-medium">{{ $message }}</p>@enderror
</x-asrama.card>
@endif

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
