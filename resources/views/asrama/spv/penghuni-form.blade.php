@extends('asrama.layouts.app')
@section('title', $resident ? 'Edit Penghuni' : 'Tambah Penghuni')
@section('content')
<a href="{{ route('spv.penghuni') }}" class="inline-flex items-center gap-1 text-label-lg text-primary-container min-h-11"><span class="material-symbols-outlined">arrow_back</span>Kembali</a>
<x-asrama.card class="max-w-2xl w-full">
  <form method="POST" action="{{ $resident ? route('spv.penghuni.update', $resident) : route('spv.penghuni.store') }}" class="grid gap-4 md:grid-cols-2">
    @csrf @if($resident) @method('PUT') @endif
    <div class="md:col-span-2"><x-asrama.input label="Nama lengkap" name="full_name" :value="$resident?->full_name" required/></div>
    <x-asrama.input label="Username / NIM" name="username" :value="$resident?->user?->username" required autocapitalize="none"/>
    <x-asrama.input label="Email (opsional)" name="email" type="email" :value="$resident?->user?->email"/>
    <div class="md:col-span-2"><x-asrama.input :label="$resident ? 'Kata sandi baru (kosongkan jika tidak diubah)' : 'Kata sandi'" name="password" type="password" autocomplete="new-password" :hint="'Minimal 8 karakter.'"/></div>
    <div class="flex flex-col gap-1.5"><label class="text-label-lg" for="room">Kamar</label>
      <select id="room" name="room_id" class="h-12 rounded-xl border border-outline-variant px-3 bg-surface-container-lowest"><option value="">Belum ada kamar</option>
      @foreach($rooms as $r)<option value="{{ $r->id }}" @selected(old('room_id', $resident?->room_id) == $r->id)>{{ $r->room_number }} ({{ $r->availability }})</option>@endforeach</select>
      @error('room_id')<p class="text-clay text-body-sm">{{ $message }}</p>@enderror</div>
    <x-asrama.input label="Angkatan" name="batch_year" type="number" inputmode="numeric" :value="$resident?->batch_year" required/>
    <x-asrama.input label="Asal daerah/kota" name="origin_city" :value="$resident?->origin_city" required/>
    <x-asrama.input label="Asal kampus" name="campus" :value="$resident?->campus" required/>
    <div class="md:col-span-2"><x-asrama.input label="Program studi" name="study_program" :value="$resident?->study_program" required/></div>
    <x-asrama.input label="Tanggal masuk" name="move_in_date" type="date" :value="$resident?->move_in_date?->toDateString()"/>
    <x-asrama.input label="Perkiraan selesai studi" name="study_end_date" type="date" :value="$resident?->study_end_date?->toDateString()"/>
    <div class="md:col-span-2"><x-asrama.button type="submit" data-loading variant="primary" icon="save" class="w-full">Simpan</x-asrama.button></div>
  </form>
</x-asrama.card>
@endsection
