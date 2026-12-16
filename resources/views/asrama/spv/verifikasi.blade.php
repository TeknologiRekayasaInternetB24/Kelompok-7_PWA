@extends('asrama.layouts.app')
@section('title', 'Verifikasi Piket')
@section('content')
@if(($pendingTotal ?? 0) > 0)
  <div role="status" class="rounded-xl bg-secondary-fixed text-on-secondary-fixed px-4 py-3 text-body-md flex items-center gap-2">
    <span class="material-symbols-outlined">hourglass_top</span>
    <span>Terdapat <b>{{ $pendingTotal }}</b> laporan piket terkirim yang menunggu verifikasi SPV.</span>
  </div>
@endif

@error('verification_note')
  <div role="alert" class="rounded-xl bg-error-container text-on-error-container px-4 py-3 text-body-md flex items-center gap-2">
    <span class="material-symbols-outlined">error</span>
    <span>{{ $message }}</span>
  </div>
@enderror

<x-asrama.card>
  <form method="GET" class="grid grid-cols-2 lg:grid-cols-4 gap-2 items-end">
    <div><label class="text-label-md text-on-surface-variant" for="t">Tanggal</label><input id="t" type="date" name="tanggal" value="{{ $date->toDateString() }}" class="h-12 w-full rounded-xl border border-outline-variant px-3 bg-surface-container-lowest"></div>
    <div>
      <label class="text-label-md text-on-surface-variant" for="s">Status</label>
      <select id="s" name="status" class="h-12 w-full rounded-xl border border-outline-variant px-2 bg-surface-container-lowest">
        <option value="">Semua</option>
        @foreach(['menunggu' => 'Menunggu verifikasi', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'dijadwalkan' => 'Belum lapor', 'selesai' => 'Terkirim', 'terlewat' => 'Terlewat'] as $k => $v)
          <option value="{{ $k }}" @selected(request('status') == $k)>{{ $v }}</option>
        @endforeach
      </select>
    </div>
    <x-asrama.button type="submit" icon="filter_alt" class="col-span-2 lg:col-span-1">Terapkan</x-asrama.button>
  </form>
</x-asrama.card>

@forelse($reports as $s)
  @php
    $vStatus = $s->effectiveVerificationStatus();
    $sortedSubs = $s->submissions->sortByDesc('attempt')->values();
    $latestSub = $sortedSubs->first();
    $previousSubs = $sortedSubs->slice(1);
    $activePhotos = $latestSub && $latestSub->photos->isNotEmpty() ? $latestSub->photos : $s->photos;
  @endphp
  <x-asrama.card>
    <div class="flex items-start justify-between gap-2">
      <div class="min-w-0">
        <p class="text-title-md truncate">{{ $s->resident->full_name }}</p>
        <p class="text-body-sm text-on-surface-variant">
          {{ $s->task->name }} · Kamar {{ $s->resident->room?->room_number ?? '-' }}
          @if($sortedSubs->count() > 1) · <b>Pengiriman #{{ $latestSub->attempt }}</b> @endif
        </p>
        @if($s->completed_at)<p class="text-body-sm text-on-surface-variant">Dikirim {{ $s->completed_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</p>@endif
      </div>
      <x-asrama.badge :tone="$s->verificationTone()">{{ $s->verificationLabel() }}</x-asrama.badge>
    </div>

    @if($s->report_note)
      <p class="rounded-xl bg-surface-container-low px-3 py-2 text-body-md"><span class="text-on-surface-variant">Catatan penghuni:</span> {{ $s->report_note }}</p>
    @endif

    @if($activePhotos->isNotEmpty())
      <div class="grid grid-cols-4 gap-2">@foreach($activePhotos as $ph)
        <a href="{{ $ph->url }}" data-lightbox="{{ $ph->url }}" class="block aspect-square"><img loading="lazy" src="{{ $ph->url }}" alt="Foto bukti {{ $loop->iteration }}" class="w-full h-full object-cover rounded-lg"></a>@endforeach</div>
    @else
      <p class="text-body-sm text-on-surface-variant italic">Belum ada foto bukti yang diunggah penghuni.</p>
    @endif

    @if($s->verified_at)
      <div class="rounded-xl px-3 py-2 text-body-sm {{ $vStatus === 'ditolak' ? 'bg-tertiary-fixed/60 text-on-tertiary-fixed-variant' : 'bg-pine/10 text-pine' }}">
        <p class="font-medium">
          {{ $vStatus === 'ditolak' ? 'Ditolak' : 'Disetujui' }} oleh {{ $s->verifier?->name ?? 'SPV' }}
          · {{ $s->verified_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
        </p>
        @if($s->verification_note)
          <p class="mt-0.5">Catatan SPV: {{ $s->verification_note }}</p>
        @endif
      </div>
    @endif

    <div class="flex flex-col gap-2 pt-1">
      @if($s->isVerified())
        <div class="min-h-11 rounded-xl px-4 text-label-lg font-semibold flex items-center justify-center gap-1.5 {{ $vStatus === 'ditolak' ? 'bg-clay/15 text-clay' : 'bg-pine/15 text-pine' }}">
          <span class="material-symbols-outlined text-[18px]">{{ $vStatus === 'ditolak' ? 'block' : 'verified' }}</span>
          <span>Verifikasi Selesai · {{ $vStatus === 'ditolak' ? 'Ditolak' : 'Disetujui' }}</span>
        </div>
      @else
        <div class="flex gap-2">
          <form method="POST" action="{{ route('spv.verifikasi.approve', $s) }}" class="flex-1"
            @if($s->status !== 'selesai' && $activePhotos->isEmpty()) data-confirm="Penghuni belum mengunggah foto bukti. Setujui piket {{ $s->resident->full_name }} secara manual?" @endif>
            @csrf
            <button type="submit" data-loading class="w-full min-h-12 rounded-xl bg-pine text-white text-label-lg font-semibold flex items-center justify-center gap-1.5 hover:opacity-95 active:scale-95 transition">
              <span class="material-symbols-outlined text-[18px]">check_circle</span>Setujui
            </button>
          </form>

          <button type="button" onclick="const f=document.getElementById('tolak-{{ $s->id }}');f.classList.toggle('hidden');if(!f.classList.contains('hidden'))f.querySelector('input[name=verification_note]')?.focus()"
            class="flex-1 min-h-12 rounded-xl bg-clay text-white text-label-lg font-semibold flex items-center justify-center gap-1.5 hover:opacity-95 active:scale-95 transition">
            <span class="material-symbols-outlined text-[18px]">cancel</span>Tolak
          </button>
        </div>

        <form id="tolak-{{ $s->id }}" method="POST" action="{{ route('spv.verifikasi.reject', $s) }}" class="{{ (string) old('_schedule_id') === (string) $s->id ? '' : 'hidden' }} flex flex-col sm:flex-row gap-2 rounded-xl bg-surface-container-low p-2.5">
          @csrf
          <input type="hidden" name="_schedule_id" value="{{ $s->id }}">
          <input type="text" name="verification_note" value="{{ (string) old('_schedule_id') === (string) $s->id ? old('verification_note') : '' }}" required maxlength="255" placeholder="Alasan penolakan piket (wajib diisi)..." aria-label="Alasan penolakan" class="flex-1 h-11 rounded-xl border border-outline-variant bg-surface-container-lowest px-3 text-body-md">
          <x-asrama.button type="submit" data-loading variant="danger" icon="send">Kirim Penolakan</x-asrama.button>
        </form>
      @endif
    </div>

    @if($previousSubs->isNotEmpty())
      <details class="rounded-xl border border-outline-variant/50 bg-surface-container-low px-3 py-2">
        <summary class="cursor-pointer text-label-md text-on-surface-variant flex items-center justify-between">
          <span>Riwayat Pengiriman Sebelumnya ({{ $previousSubs->count() }})</span>
          <span class="material-symbols-outlined text-[18px]">history</span>
        </summary>
        <div class="mt-2 flex flex-col gap-2.5 divide-y divide-outline-variant/30">
          @foreach($previousSubs as $prev)
            <div class="pt-2 first:pt-0 flex flex-col gap-1.5">
              <div class="flex items-center justify-between gap-2">
                <span class="text-label-md">
                  Pengiriman #{{ $prev->attempt }}
                  @if($prev->submitted_at) · {{ $prev->submitted_at->timezone('Asia/Jakarta')->format('H:i') }} WIB @endif
                </span>
                <x-asrama.badge :tone="$prev->verificationTone()">{{ $prev->verificationLabel() }}</x-asrama.badge>
              </div>
              @if($prev->report_note)
                <p class="text-body-sm text-on-surface-variant">Catatan penghuni: {{ $prev->report_note }}</p>
              @endif
              @if($prev->verified_at)
                <p class="text-body-sm {{ $prev->verification_status === 'ditolak' ? 'text-clay font-medium' : 'text-pine' }}">
                  {{ $prev->verification_status === 'ditolak' ? 'Ditolak' : 'Disetujui' }} oleh {{ $prev->verifier?->name ?? 'SPV' }}
                  ({{ $prev->verified_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB){{ $prev->verification_note ? ' — '.$prev->verification_note : '' }}
                </p>
              @endif
              @if($prev->photos->isNotEmpty())
                <div class="grid grid-cols-4 gap-2">
                  @foreach($prev->photos as $ph)
                    <a href="{{ $ph->url }}" data-lightbox="{{ $ph->url }}" class="block aspect-square"><img loading="lazy" src="{{ $ph->url }}" alt="Foto pengiriman #{{ $prev->attempt }}" class="w-full h-full object-cover rounded-lg opacity-90"></a>
                  @endforeach
                </div>
              @endif
            </div>
          @endforeach
        </div>
      </details>
    @endif
  </x-asrama.card>
@empty
  <x-asrama.card><x-asrama.empty icon="inbox" title="Tidak ada laporan" text="Tidak ada data piket pada tanggal ini."/></x-asrama.card>
@endforelse
{{ $reports->links() }}
@endsection
