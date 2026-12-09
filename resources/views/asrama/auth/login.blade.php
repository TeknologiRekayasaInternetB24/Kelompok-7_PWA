@extends('asrama.layouts.app')
@section('title', 'Masuk')
@section('bare')
<div class="min-h-screen flex items-stretch justify-center">
 <div class="w-full max-w-[430px] md:max-w-md lg:max-w-4xl lg:grid lg:grid-cols-2 lg:my-auto lg:rounded-3xl lg:overflow-hidden lg:shadow-xl bg-surface flex flex-col">
  <div class="bg-primary-container text-white px-6 pt-safe pt-10 pb-12 lg:flex lg:flex-col lg:justify-center rounded-b-[2rem] lg:rounded-none relative overflow-hidden">
    <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-white/5"></div>
    <div class="absolute -left-8 -bottom-10 w-32 h-32 rounded-full bg-secondary-container/20"></div>
    <x-asrama.logo class="h-16 w-16 relative"/>
    <h1 class="text-display-lg mt-4 relative">MyAsrama</h1>
    <p class="text-label-lg tracking-wider uppercase text-secondary-container mt-1 relative">PESMA SDM IPTEK</p>
    <p class="text-body-md text-white/80 mt-3 max-w-xs relative">Monitoring piket dan amal yaumi penghuni asrama, dalam satu tempat.</p>
  </div>
  <div class="px-6 py-8 flex-1 flex flex-col justify-center">
    <h2 class="text-headline-md text-primary-container">Masuk</h2>
    <p class="text-body-md text-on-surface-variant mb-5">Gunakan username/NIM dan kata sandi dari pengurus. Akun tidak dapat mendaftar sendiri.</p>
    @if($errors->has('username') || $errors->has('password'))
      <div role="alert" class="mb-4 rounded-xl bg-tertiary-fixed text-on-tertiary-fixed-variant px-4 py-3 text-body-md font-medium flex gap-2"><span class="material-symbols-outlined">error</span><span>{{ $errors->first('username') ?: $errors->first('password') }}</span></div>
    @endif
    <form method="POST" action="{{ route('asrama.login.submit') }}" class="flex flex-col gap-4" novalidate>
      @csrf
      <div class="flex flex-col gap-1.5">
        <label for="username" class="text-label-lg">Username / NIM</label>
        <input id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" autocapitalize="none" class="h-12 w-full rounded-xl border border-outline-variant bg-surface-container-lowest px-4 text-body-lg">
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="password" class="text-label-lg">Kata sandi</label>
        <div class="relative">
          <input id="password" name="password" type="password" required autocomplete="current-password" class="h-12 w-full rounded-xl border border-outline-variant bg-surface-container-lowest pl-4 pr-12 text-body-lg">
          <button type="button" id="toggle-pw" aria-label="Tampilkan kata sandi" class="absolute right-0 top-0 h-12 w-12 flex items-center justify-center text-on-surface-variant"><span class="material-symbols-outlined">visibility</span></button>
        </div>
      </div>
      <label class="flex items-center gap-3 min-h-11 text-body-md"><input type="checkbox" name="remember" value="1" class="w-5 h-5 accent-primary-container">Ingat saya di perangkat ini</label>
      <button data-loading type="submit" class="min-h-12 rounded-xl bg-secondary-container text-on-secondary-container text-label-lg font-semibold flex items-center justify-center gap-2 active:scale-95 transition">Masuk</button>
    </form>

    <div class="mt-6 pt-4 border-t border-outline-variant/40 flex flex-col items-center gap-2 text-center">
      <p class="text-body-sm text-on-surface-variant">Penghuni lupa kata sandi?</p>
      <button type="button" id="open-forgot" class="min-h-11 px-4 rounded-xl bg-surface-container hover:bg-surface-container-high text-primary-container text-label-lg inline-flex items-center gap-2 transition">
        <span class="material-symbols-outlined text-[18px]">lock_reset</span>Ajukan Lupa Kata Sandi ke SPV
      </button>
    </div>
  </div>
 </div>
</div>

<dialog id="forgot-dialog" class="rounded-2xl p-0 w-[calc(100%-2rem)] max-w-md backdrop:bg-black/50 m-auto bg-surface text-on-surface">
  <div class="p-5 flex flex-col gap-4">
    <div class="flex items-start justify-between gap-3">
      <div class="flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-xl bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">lock_reset</span></div>
        <div>
          <h3 class="text-title-md text-primary-container">Lupa Kata Sandi Penghuni</h3>
          <p class="text-body-sm text-on-surface-variant">Permintaan akan masuk ke panel SPV asrama.</p>
        </div>
      </div>
      <button type="button" id="close-forgot" aria-label="Tutup" class="w-10 h-10 rounded-full hover:bg-surface-container flex items-center justify-center"><span class="material-symbols-outlined">close</span></button>
    </div>

    <form method="POST" action="{{ route('asrama.password.forgot') }}" class="flex flex-col gap-3">
      @csrf
      <div class="flex flex-col gap-1.5">
        <label for="forgot_username" class="text-label-lg">Username / NIM Penghuni</label>
        <input id="forgot_username" name="forgot_username" value="{{ old('forgot_username') }}" required autocapitalize="none" placeholder="mis. ahmad.nuur.hasan" class="h-12 w-full rounded-xl border {{ $errors->has('forgot_username') ? 'border-clay' : 'border-outline-variant' }} bg-surface-container-lowest px-4 text-body-lg">
        @error('forgot_username')<p class="text-body-sm text-clay font-medium">{{ $message }}</p>@enderror
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="forgot_note" class="text-label-lg">Catatan / No. WhatsApp (opsional)</label>
        <input id="forgot_note" name="note" value="{{ old('note') }}" maxlength="150" placeholder="mis. Kamar A2 / WA 0812xxxx" class="h-12 w-full rounded-xl border {{ $errors->has('note') ? 'border-clay' : 'border-outline-variant' }} bg-surface-container-lowest px-4 text-body-lg">
        @error('note')<p class="text-body-sm text-clay font-medium">{{ $message }}</p>@enderror
      </div>
      <p class="text-body-sm text-on-surface-variant">Kata sandi penghuni dikelola oleh SPV. Setelah mengirim pengajuan, temui atau hubungi SPV untuk menerima kata sandi baru.</p>
      <div class="flex gap-2 justify-end pt-1">
        <button type="button" id="cancel-forgot" class="h-12 px-4 rounded-xl bg-surface-container text-label-lg">Batal</button>
        <button data-loading type="submit" class="h-12 px-5 rounded-xl bg-primary-container text-white text-label-lg flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">send</span>Kirim ke SPV</button>
      </div>
    </form>
  </div>
</dialog>

<script>
document.getElementById('toggle-pw').addEventListener('click',function(){const i=document.getElementById('password'),s=i.type==='password';i.type=s?'text':'password';this.setAttribute('aria-label',s?'Sembunyikan kata sandi':'Tampilkan kata sandi');this.firstElementChild.textContent=s?'visibility_off':'visibility'});
(function(){
  const dlg=document.getElementById('forgot-dialog');
  document.getElementById('open-forgot').addEventListener('click',()=>dlg.showModal());
  document.getElementById('close-forgot').addEventListener('click',()=>dlg.close());
  document.getElementById('cancel-forgot').addEventListener('click',()=>dlg.close());
  @if($errors->has('forgot_username') || $errors->has('note'))
  dlg.showModal();
  @endif
})();
</script>
@endsection
