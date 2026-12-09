@extends('asrama.layouts.app')
@section('title', 'Ganti Kata Sandi')
@section('content')
@php
  $u = auth()->user();
  $isSpv = $u?->role === 'pengurus';
  $updateRoute = $isSpv ? route('spv.password.update') : route('app.password.update');
@endphp
<x-asrama.card title="Ubah Kata Sandi Akun" icon="lock_reset" class="max-w-xl w-full">
  <p class="text-body-md text-on-surface-variant -mt-1">
    @if($isSpv)
      Perubahan kata sandi SPV langsung aktif seketika tanpa memerlukan persetujuan admin atau pihak mana pun.
    @else
      Gunakan kata sandi baru minimal 8 karakter. Jika suatu saat lupa kata sandi, gunakan tombol pengajuan ke SPV di halaman Masuk.
    @endif
  </p>

  <div class="rounded-xl bg-surface-container-low px-4 py-3 flex items-center justify-between gap-2 text-body-sm">
    <span class="text-on-surface-variant">Akun aktif</span>
    <span class="font-semibold text-primary-container">{{ $u->name }} ({{ $u->username }})</span>
  </div>

  <form method="POST" action="{{ $updateRoute }}" class="flex flex-col gap-4">
    @csrf
    @method('PUT')
    <x-asrama.input label="Kata sandi saat ini" name="current_password" type="password" required autocomplete="current-password"/>
    <x-asrama.input label="Kata sandi baru" name="password" type="password" required autocomplete="new-password" hint="Minimal 8 karakter dan berbeda dari kata sandi lama."/>
    <x-asrama.input label="Konfirmasi kata sandi baru" name="password_confirmation" type="password" required autocomplete="new-password"/>
    <x-asrama.button type="submit" data-loading variant="primary" icon="save" class="w-full">Simpan Kata Sandi Baru</x-asrama.button>
  </form>
</x-asrama.card>
@endsection
