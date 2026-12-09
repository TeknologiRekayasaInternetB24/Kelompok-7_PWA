@extends('asrama.layouts.app')
@section('title', 'Verifikasi Piket')
@section('content')
<div role="note" class="rounded-xl bg-secondary-fixed text-on-secondary-fixed px-4 py-3 text-body-md flex gap-2"><span class="material-symbols-outlined">info</span>
  <span>Fitur Setujui/Tolak <b>belum tersedia</b>: skema belum memiliki kolom status verifikasi dan alasan tolak. Halaman ini menampilkan laporan masuk dan foto bukti.</span></div>
<x-asrama.card>
  <form method="GET" class="grid grid-cols-2 lg:grid-cols-4 gap-2 items-end">
    <div><label class="text-label-md text-on-surface-variant" for="t">Tanggal</label><input id="t" type="date" name="tanggal" value="{{ $date->toDateString() }}" class="h-12 w-full rounded-xl border border-outline-variant px-3 bg-surface-container-lowest"></div>
    <div><label class="text-label-md text-on-surface-variant" for="s">Status</label><select id="s" name="status" class="h-12 w-full rounded-xl border border-outline-variant px-2 bg-surface-container-lowest"><option value="">Semua</option>@foreach(['dijadwalkan'=>'Belum lapor','selesai'=>'Terkirim','terlewat'=>'Terlewat'] as $k=>$v)<option value="{{ $k }}" @selected(request('status')==$k)>{{ $v }}</option>@endforeach</select></div>
    <x-asrama.button type="submit" icon="filter_alt" class="col-span-2 lg:col-span-1">Terapkan</x-asrama.button>
  </form>
</x-asrama.card>
@forelse($reports as $s)
  <x-asrama.card>
    <div class="flex items-start justify-between gap-2">
      <div class="min-w-0"><p class="text-title-md truncate">{{ $s->resident->full_name }}</p><p class="text-body-sm text-on-surface-variant">{{ $s->task->name }} · Kamar {{ $s->resident->room?->room_number ?? '-' }}</p>
        @if($s->completed_at)<p class="text-body-sm text-on-surface-variant">Dikirim {{ $s->completed_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</p>@endif</div>
      <x-asrama.badge :tone="['selesai'=>'ok','terlewat'=>'bad','dijadwalkan'=>'warn'][$s->status]">{{ ['selesai'=>'Terkirim','terlewat'=>'Terlewat','dijadwalkan'=>'Belum lapor'][$s->status] }}</x-asrama.badge>
    </div>
    @if($s->photos->isNotEmpty())
      <div class="grid grid-cols-4 gap-2">@foreach($s->photos as $ph)
        <a href="{{ $ph->url }}" data-lightbox="{{ $ph->url }}" class="block aspect-square"><img loading="lazy" src="{{ $ph->url }}" alt="Foto bukti {{ $loop->iteration }}" class="w-full h-full object-cover rounded-lg"></a>@endforeach</div>
    @endif
    <div class="flex gap-2">
      <button disabled class="flex-1 min-h-12 rounded-xl bg-pine/40 text-white text-label-lg opacity-60 cursor-not-allowed">Setujui · Belum tersedia</button>
      <button disabled class="flex-1 min-h-12 rounded-xl bg-clay/40 text-white text-label-lg opacity-60 cursor-not-allowed">Tolak · Belum tersedia</button>
    </div>
  </x-asrama.card>
@empty
  <x-asrama.card><x-asrama.empty icon="inbox" title="Tidak ada laporan" text="Tidak ada data piket pada tanggal ini."/></x-asrama.card>
@endforelse
{{ $reports->links() }}
@endsection
