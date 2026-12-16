@extends('asrama.layouts.app')
@section('title', 'Piket')
@section('content')
@php
  $todayItem = $todaySchedule?->loadCount('photos');
  $latestTodaySub = $todayItem?->submissions?->sortByDesc('attempt')->first();
  $todayPhotoCount = $latestTodaySub ? $latestTodaySub->photos()->count() : ($todayItem?->photos_count ?? 0);
  $statusTone = ['dijadwalkan' => 'warn', 'selesai' => 'ok', 'terlewat' => 'bad'];
  $statusText = ['dijadwalkan' => 'Dijadwalkan', 'selesai' => 'Terkirim', 'terlewat' => 'Terlewat'];
  $canReport = $todayItem && ($todayItem->status === 'dijadwalkan' || $todayItem->verification_status === 'ditolak');
@endphp
<div class="lg:grid lg:grid-cols-2 lg:gap-4 flex flex-col gap-4 items-start">
 <div class="w-full flex flex-col gap-4">
  {{-- Laporan bukti --}}
  <x-asrama.card title="Laporan Bukti Piket" icon="photo_camera" class="w-full">
    @if($canReport)
      @if($todayItem->verification_status === 'ditolak')
        <div role="alert" class="rounded-xl bg-tertiary-fixed/70 text-on-tertiary-fixed-variant p-3 text-body-md">
          <p class="font-semibold">Laporan piket sebelumnya ditolak oleh SPV.</p>
          @if($todayItem->verification_note)<p class="text-body-sm mt-0.5">Alasan: {{ $todayItem->verification_note }}</p>@endif
          <p class="text-body-sm mt-1">Silakan ambil ulang foto bukti piket dan kirim kembali.</p>
        </div>
      @endif
      <div class="rounded-xl bg-surface-container-low p-3 text-body-md"><span class="text-on-surface-variant">Tugas hari ini:</span> <b>{{ $todayItem->task->name }}</b></div>
      <div id="cam-root" class="flex flex-col gap-3" data-name="{{ $resident->full_name }}" data-area="{{ $todayItem->task->name }}"
           data-token-url="{{ route('app.piket.token') }}" data-store-url="{{ route('app.piket.store') }}">
        <div class="relative aspect-[3/4] max-h-[60vh] w-full rounded-2xl bg-inverse-surface overflow-hidden flex items-center justify-center">
          <video id="cam-video" class="absolute inset-0 w-full h-full object-cover hidden" playsinline muted autoplay></video>
          <div id="cam-msg" class="relative text-center text-white/90 p-5 text-body-md flex flex-col items-center gap-2">
            <span class="material-symbols-outlined text-[40px]">videocam</span><p>Kamera belum aktif. Foto bukti wajib diambil langsung dari kamera (tanpa galeri).</p></div>
        </div>
        <div class="flex gap-2">
          <button id="cam-open" type="button" class="flex-1 min-h-12 rounded-xl bg-primary-container text-white text-label-lg flex items-center justify-center gap-2"><span class="material-symbols-outlined">videocam</span>Buka Kamera</button>
          <button id="cam-shutter" type="button" disabled class="min-h-12 w-16 rounded-full bg-secondary-container text-on-secondary-container disabled:opacity-40 flex items-center justify-center" aria-label="Ambil foto"><span class="material-symbols-outlined icon-fill">photo_camera</span></button>
        </div>
        <div id="cam-preview" class="hidden rounded-xl bg-surface-container p-3 flex flex-col gap-2">
          <img id="cam-preview-img" alt="Pratinjau foto" class="w-full rounded-lg">
          <div class="flex gap-2"><button id="cam-retake" type="button" class="flex-1 min-h-12 rounded-xl border border-outline-variant text-label-lg">Ulangi</button>
            <button id="cam-use" type="button" class="flex-1 min-h-12 rounded-xl bg-primary-container text-white text-label-lg">Gunakan</button></div>
        </div>
        <div><p class="text-label-lg mb-1">Foto terpilih (<span id="cam-count">0</span>/4, minimal 2)</p>
          <div id="cam-thumbs" class="grid grid-cols-4 gap-2"></div></div>
        <div class="flex flex-col gap-1"><label for="cam-note" class="text-label-lg">Catatan singkat (opsional)</label>
          <textarea id="cam-note" name="note" maxlength="255" rows="2" placeholder="Tulis catatan pengerjaan piket bila perlu..." class="rounded-xl border border-outline-variant bg-surface-container-lowest px-3 py-2 text-body-md"></textarea></div>
        <p id="cam-error" role="alert" class="hidden text-body-md text-clay font-medium"></p>
        <button id="cam-send" type="button" disabled class="min-h-12 rounded-xl bg-secondary-container text-on-secondary-container text-label-lg font-semibold disabled:opacity-40 flex items-center justify-center gap-2"><span class="material-symbols-outlined">send</span>Kirim Bukti</button>
        <p class="text-body-sm text-on-surface-variant">Kamera hanya berfungsi di HTTPS atau localhost. Foto diberi watermark waktu WIB, nama, dan area, lalu dikompres sebelum dikirim.</p>
      </div>
    @else
      <div class="rounded-xl bg-surface-container p-4 flex gap-3 items-start">
        <span class="material-symbols-outlined text-[28px] text-outline">lock</span>
        <div><p class="text-title-md">Form laporan terkunci</p>
          <p class="text-body-md text-on-surface-variant">
            @if(! $resident) Akun Anda belum terhubung dengan data penghuni.
            @elseif($todayItem && $todayItem->effectiveVerificationStatus() === 'disetujui') Bukti piket hari ini sudah disetujui oleh SPV. Terima kasih!
            @elseif($todayItem && $todayItem->status === 'selesai') Bukti piket hari ini sudah terkirim ({{ $todayPhotoCount }} foto) dan menunggu verifikasi SPV.
            @elseif($todayItem) Jadwal piket hari ini berstatus {{ $statusText[$todayItem->status] ?? $todayItem->status }}.
            @else Anda tidak terjadwal piket hari ini. Form hanya terbuka bagi petugas piket pada hari bertugas. @endif
          </p></div>
      </div>
    @endif
  </x-asrama.card>

  <x-asrama.card title="Jadwal Piket Saya" icon="event">
    @forelse($upcoming as $s)
      <div class="flex items-center gap-3 py-1.5">
        <div class="w-12 shrink-0 text-center rounded-lg bg-surface-container py-1"><p class="text-label-sm text-on-surface-variant">{{ $s->duty_date->locale('id')->translatedFormat('D') }}</p><p class="text-title-md text-primary-container">{{ $s->duty_date->format('d') }}</p></div>
        <div class="flex-1 min-w-0"><p class="text-label-lg truncate">{{ $s->task->name }}</p><p class="text-body-sm text-on-surface-variant">{{ $s->duty_date->locale('id')->translatedFormat('F Y') }}</p></div>
        <x-asrama.badge :tone="$s->verificationTone()">{{ $s->verificationLabel() }}</x-asrama.badge>
      </div>
    @empty
      <x-asrama.empty icon="event_available" title="Belum ada jadwal mendatang"/>
    @endforelse
  </x-asrama.card>
 </div>

 <div class="w-full flex flex-col gap-4">
  <x-asrama.card title="Tugas / SOP Piket" icon="menu_book">
    @forelse($tasks as $t)
      <details class="rounded-xl bg-surface-container-low px-3 py-2">
        <summary class="min-h-11 flex items-center cursor-pointer text-label-lg">{{ $t->name }}</summary>
        <p class="text-body-md text-on-surface-variant pb-2">{{ $t->description ?: 'Belum ada deskripsi SOP.' }}</p>
      </details>
    @empty
      <x-asrama.empty icon="rule" title="Belum ada daftar tugas"/>
    @endforelse
  </x-asrama.card>

  <x-asrama.card title="Riwayat Laporan" icon="history">
    @forelse($history as $s)
      @if($s->submissions->isNotEmpty())
        @foreach($s->submissions->sortByDesc('attempt') as $sub)
          <div class="py-2.5 border-b border-outline-variant/30 last:border-0 flex flex-col gap-1">
            <div class="flex items-center justify-between gap-2">
              <p class="text-label-lg truncate">
                {{ $s->task->name }}
                @if($s->submissions->count() > 1)
                  <span class="text-body-sm font-normal text-on-surface-variant">· Pengiriman #{{ $sub->attempt }}</span>
                @endif
              </p>
              <x-asrama.badge :tone="$sub->verificationTone()">{{ $sub->verificationLabel() }}</x-asrama.badge>
            </div>
            <p class="text-body-sm text-on-surface-variant">
              {{ $s->duty_date->locale('id')->translatedFormat('l, d F Y') }}
              @if($sub->submitted_at) · {{ $sub->submitted_at->timezone('Asia/Jakarta')->format('H:i') }} WIB @endif
              · {{ $sub->photos->count() }} foto
            </p>
            @if($sub->report_note)
              <p class="text-body-sm text-on-surface-variant">Catatan laporan: {{ $sub->report_note }}</p>
            @endif
            @if($sub->verified_at)
              <p class="text-body-sm {{ $sub->verification_status === 'ditolak' ? 'text-clay font-medium' : 'text-pine' }}">
                {{ $sub->verification_status === 'ditolak' ? 'Ditolak' : 'Disetujui' }} oleh {{ $sub->verifier?->name ?? 'SPV' }}
                ({{ $sub->verified_at->timezone('Asia/Jakarta')->format('d/m H:i') }} WIB){{ $sub->verification_note ? ' — '.$sub->verification_note : '' }}
              </p>
            @elseif($sub->verification_note)
              <p class="text-body-sm {{ $sub->verification_status === 'ditolak' ? 'text-clay font-medium' : 'text-on-surface-variant' }}">Catatan SPV: {{ $sub->verification_note }}</p>
            @endif
          </div>
        @endforeach
      @else
        <div class="py-2 border-b border-outline-variant/30 last:border-0">
          <div class="flex items-center justify-between gap-2"><p class="text-label-lg truncate">{{ $s->task->name }}</p>
            <x-asrama.badge :tone="$s->verificationTone()">{{ $s->verificationLabel() }}</x-asrama.badge></div>
          <p class="text-body-sm text-on-surface-variant">{{ $s->duty_date->locale('id')->translatedFormat('l, d F Y') }} · {{ $s->photos->count() }} foto</p>
          @if($s->verification_note)
            <p class="text-body-sm {{ $s->effectiveVerificationStatus() === 'ditolak' ? 'text-clay font-medium' : 'text-on-surface-variant' }}">Catatan SPV: {{ $s->verification_note }}</p>
          @endif
        </div>
      @endif
    @empty
      <x-asrama.empty icon="inbox" title="Belum ada riwayat laporan"/>
    @endforelse
  </x-asrama.card>
 </div>
</div>
@endsection

@if(true)
@push('scripts')
@if($canReport ?? false)
<script src="{{ asset('asrama/camera.js') }}" defer></script>
@endif
@endpush
@endif
