@extends('asrama.layouts.app')
@section('title', 'Rekap Daily Habit')
@section('content')
<x-asrama.card>
  <form method="GET" class="grid grid-cols-2 lg:grid-cols-5 gap-2 items-end">
    <div class="col-span-2 lg:col-span-1"><label class="text-label-md text-on-surface-variant" for="t">Tanggal</label><input id="t" type="date" name="tanggal" value="{{ $date->toDateString() }}" class="h-12 w-full rounded-xl border border-outline-variant px-3 bg-surface-container-lowest"></div>
    <div><label class="text-label-md text-on-surface-variant" for="k">Kamar</label><select id="k" name="kamar" class="h-12 w-full rounded-xl border border-outline-variant px-2 bg-surface-container-lowest"><option value="">Semua</option>@foreach($rooms as $r)<option value="{{ $r->id }}" @selected(request('kamar')==$r->id)>{{ $r->room_number }}</option>@endforeach</select></div>
    <div><label class="text-label-md text-on-surface-variant" for="s">Status</label><select id="s" name="status" class="h-12 w-full rounded-xl border border-outline-variant px-2 bg-surface-container-lowest"><option value="">Semua</option><option value="sudah" @selected(request('status')=='sudah')>Sudah isi</option><option value="belum" @selected(request('status')=='belum')>Belum isi</option></select></div>
    <x-asrama.button type="submit" icon="filter_alt">Terapkan</x-asrama.button>
    <x-asrama.button variant="accent" :href="route('spv.rekap.export', request()->query())" icon="download">Ekspor CSV</x-asrama.button>
  </form>
</x-asrama.card>
<x-asrama.card :title="'Rekap '.$date->translatedFormat('d F Y')" icon="fact_check">
  <p class="text-body-sm text-on-surface-variant -mt-2">Ekspor Excel/PDF belum tersedia (tanpa paket tambahan); CSV dapat dibuka di Excel.</p>
  @forelse($rows as $r)
    @php $p = $r['total'] ? round($r['done']*100/$r['total']) : 0; @endphp
    <a href="{{ route('spv.rekap.show', $r['resident']) }}" class="flex items-center gap-3 p-3 rounded-xl bg-surface-container-low hover:bg-surface-container min-h-14">
      <div class="flex-1 min-w-0"><p class="text-label-lg truncate">{{ $r['resident']->full_name }}</p><p class="text-body-sm text-on-surface-variant">Kamar {{ $r['resident']->room?->room_number ?? '-' }} · {{ $r['filled'] }}/{{ $r['total'] }} terisi</p>
        <div class="h-2 mt-1.5 rounded-full bg-surface-container overflow-hidden"><div class="h-full rounded-full {{ $r['filled']===0 ? 'bg-clay' : 'bg-primary-container' }}" style="width: {{ $p }}%"></div></div></div>
      <x-asrama.badge :tone="$r['filled']===0 ? 'bad' : ($p>=80 ? 'ok' : 'warn')">{{ $r['filled']===0 ? 'Belum' : $p.'%' }}</x-asrama.badge>
    </a>
  @empty <x-asrama.empty icon="search_off" title="Tidak ada data" text="Tidak ada penghuni aktif yang cocok dengan filter."/> @endforelse
</x-asrama.card>
@endsection
