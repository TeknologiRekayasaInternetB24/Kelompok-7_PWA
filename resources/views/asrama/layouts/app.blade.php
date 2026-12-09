<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#0F3D3A">
<title>@yield('title', 'MyAsrama') · MyAsrama PESMA SDM IPTEK</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: {
 colors: {"surface-dim":"#cbded9","surface":"#eafef8","on-surface":"#0d1f1c","on-secondary-container":"#704b00","primary-fixed":"#beebe6","on-secondary":"#ffffff","surface-container-low":"#e4f8f3","on-primary":"#ffffff","surface-container-high":"#d9ece7","on-secondary-fixed":"#281800","secondary-fixed-dim":"#feba44","outline":"#717977","outline-variant":"#c0c8c6","on-error-container":"#93000a","surface-container-lowest":"#ffffff","on-surface-variant":"#404847","error":"#ba1a1a","primary-container":"#0f3d3a","tertiary-fixed-dim":"#ffb4a5","tertiary-container":"#681b0c","secondary-container":"#feba44","surface-tint":"#3b6662","tertiary-fixed":"#ffdad3","on-primary-container":"#7ca8a3","tertiary":"#490600","primary":"#002624","secondary":"#7f5600","secondary-fixed":"#ffddaf","inverse-surface":"#233431","primary-fixed-dim":"#a3cfca","error-container":"#ffdad6","surface-container":"#def2ed","on-tertiary-fixed-variant":"#7e2b1a","on-tertiary-container":"#ef8069","clay":"#E0745E","sand":"#F2E6D6","pine":"#1B5E50"},
 fontFamily: {sans:["Inter","system-ui","sans-serif"]},
 fontSize: {"title-md":["16px",{lineHeight:"22px",fontWeight:"600"}],"headline-md":["22px",{lineHeight:"28px",letterSpacing:"-0.01em",fontWeight:"600"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.03em",fontWeight:"600"}],"headline-lg":["26px",{lineHeight:"34px",letterSpacing:"-0.015em",fontWeight:"600"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px"}],"body-md":["14px",{lineHeight:"20px"}],"body-sm":["12px",{lineHeight:"16px"}],"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"500"}],"headline-sm":["18px",{lineHeight:"24px",letterSpacing:"-0.005em",fontWeight:"600"}],"display-lg":["32px",{lineHeight:"40px",letterSpacing:"-0.02em",fontWeight:"700"}]},
 spacing: {"space-xs":"0.25rem","space-sm":"0.5rem","space-md":"1rem","space-lg":"1.5rem","space-xl":"2rem"}
}}};
</script>
<style>
html,body{margin:0;min-height:100%;} body{font-family:Inter,system-ui,sans-serif;overscroll-behavior-y:none;-webkit-tap-highlight-color:transparent}
.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px)} .pt-safe{padding-top:env(safe-area-inset-top,0px)}
.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24;vertical-align:middle}
.icon-fill{font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24}
:focus-visible{outline:3px solid #F4B13B;outline-offset:2px}
@keyframes sk{0%{opacity:.5}50%{opacity:1}100%{opacity:.5}} .sk{animation:sk 1.2s infinite;background:#d9ece7;border-radius:.75rem}
dialog::backdrop{background:rgba(13,31,28,.55)}
</style>
@stack('head')
</head>
<body class="bg-sand text-on-surface antialiased">
@php
  $u = auth()->user();
  $isSpv = $u?->role === 'pengurus';
  $nav = $isSpv ? [
    ['spv.home','Dashboard','dashboard'],['spv.rekap','Rekap Habit','fact_check'],['spv.verifikasi','Verifikasi','verified'],
    ['spv.jadwal','Jadwal','event'],['spv.penghuni','Penghuni','groups'],['spv.kamar','Kamar','meeting_room'],['spv.habit','Habit','tune'],
  ] : [['app.home','Home','home'],['app.habit','Daily Habit','checklist'],['app.piket','Piket','cleaning_services']];
  $title = trim($__env->yieldContent('title', 'MyAsrama'));
@endphp

@if($__env->hasSection('bare'))
@yield('bare')
@else
{{-- Sidebar desktop --}}
<aside class="hidden lg:flex fixed inset-y-0 left-0 w-64 flex-col bg-primary-container text-white p-5 z-40">
  <div class="flex items-center gap-3 mb-8"><x-asrama.logo class="h-10 w-10"/><div><div class="text-headline-sm leading-none">MyAsrama</div><div class="text-[10px] tracking-wider uppercase text-on-primary-container font-semibold mt-1">PESMA SDM IPTEK</div></div></div>
  <nav class="flex flex-col gap-1" aria-label="Menu utama">
    @foreach($nav as [$r,$l,$i])
      @php $on = request()->routeIs($r) || (str_starts_with($r,'spv.') && $r!=='spv.home' && request()->routeIs($r.'.*')); @endphp
      <a href="{{ route($r) }}" @if($on) aria-current="page" @endif class="flex items-center gap-3 h-12 px-4 rounded-xl text-label-lg {{ $on ? 'bg-secondary-container text-on-secondary-container' : 'text-white/85 hover:bg-white/10' }}">
        <span class="material-symbols-outlined {{ $on ? 'icon-fill' : '' }}">{{ $i }}</span>{{ $l }}</a>
    @endforeach
  </nav>
  <div class="mt-auto pt-4 border-t border-white/15">
    <div class="text-label-lg truncate">{{ $u->name }}</div>
    <div class="text-body-sm text-on-primary-container mb-3">{{ $isSpv ? 'SPV' : 'Pengguna' }}</div>
    @php $pwRoute = $isSpv ? 'spv.password' : 'app.password'; $pwOn = request()->routeIs($pwRoute); @endphp
    <a href="{{ route($pwRoute) }}" class="w-full h-11 mb-2 rounded-xl {{ $pwOn ? 'bg-secondary-container text-on-secondary-container' : 'bg-white/10 hover:bg-white/20 text-white' }} text-label-lg flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[18px]">lock_reset</span>Ganti Sandi</a>
    <form method="POST" action="{{ route('asrama.logout') }}">@csrf
      <button class="w-full h-11 rounded-xl bg-white/10 hover:bg-white/20 text-label-lg flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[18px]">logout</span>Keluar</button></form>
  </div>
</aside>

<div class="lg:pl-64 min-h-screen">
 <div class="mx-auto w-full max-w-[430px] md:max-w-3xl lg:max-w-6xl bg-surface min-h-screen shadow-[0_8px_30px_rgba(15,61,58,0.08)] lg:shadow-none lg:bg-transparent flex flex-col">
  <header class="sticky top-0 z-30 bg-surface/90 backdrop-blur-xl pt-safe shadow-[0_1px_8px_rgba(0,0,0,0.04)] lg:bg-sand/90">
    <div class="h-16 px-4 lg:px-8 flex items-center justify-between gap-3">
      <div class="flex items-center gap-2 lg:hidden"><x-asrama.logo class="h-9 w-9"/><div class="leading-none"><div class="text-headline-sm text-primary-container">MyAsrama</div><div class="text-[10px] tracking-wider uppercase text-on-surface-variant font-semibold mt-0.5">PESMA SDM IPTEK</div></div></div>
      <h1 class="hidden lg:block text-headline-md text-primary-container">{{ $title }}</h1>
      <div class="flex items-center gap-2">
        <span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed text-label-sm">{{ $isSpv ? 'SPV' : 'Santri' }}</span>
        <a href="{{ route($isSpv ? 'spv.password' : 'app.password') }}" aria-label="Ganti Kata Sandi" class="lg:hidden w-11 h-11 rounded-full bg-surface-container text-primary-container flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">lock_reset</span></a>
        <form method="POST" action="{{ route('asrama.logout') }}" class="lg:hidden">@csrf
          <button aria-label="Keluar" class="w-11 h-11 rounded-full bg-primary-container text-white flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">logout</span></button></form>
      </div>
    </div>
    <div class="px-4 pb-2 lg:hidden text-label-md text-on-surface-variant font-medium">{{ $title }}</div>
  </header>

  <main class="flex-1 px-4 lg:px-8 py-4 pb-28 lg:pb-10 flex flex-col gap-4">@yield('content')</main>
 </div>
</div>

{{-- Bottom nav mobile --}}
<nav class="lg:hidden fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[430px] md:max-w-3xl z-40 bg-surface-container-lowest border-t border-outline-variant/40 pb-safe" aria-label="Menu utama">
  <ul class="flex">
   @foreach($nav as [$r,$l,$i])
    @php $on = request()->routeIs($r) || (str_starts_with($r,'spv.') && $r!=='spv.home' && request()->routeIs($r.'.*')); @endphp
    <li class="flex-1"><a href="{{ route($r) }}" @if($on) aria-current="page" @endif class="flex flex-col items-center justify-center gap-0.5 h-16 min-w-[44px] {{ $on ? 'text-primary-container' : 'text-on-surface-variant' }}">
      <span class="material-symbols-outlined px-4 py-0.5 rounded-full {{ $on ? 'bg-secondary-container icon-fill' : '' }}">{{ $i }}</span>
      <span class="text-[10px] font-semibold leading-none truncate max-w-full px-0.5">{{ $l }}</span></a></li>
   @endforeach
  </ul>
</nav>

@endif

{{-- Toast --}}
<div id="toasts" class="fixed top-4 inset-x-0 z-[60] flex flex-col items-center gap-2 px-4 pointer-events-none" aria-live="polite">
  @if(session('toast'))<x-asrama.toast>{{ session('toast') }}</x-asrama.toast>@endif
  @if(session('error'))<x-asrama.toast tone="error">{{ session('error') }}</x-asrama.toast>@endif
  @foreach((array) session('warn', []) as $w)<x-asrama.toast tone="warn">{{ $w }}</x-asrama.toast>@endforeach
</div>

{{-- Dialog konfirmasi --}}
<dialog id="confirm-dialog" class="rounded-2xl p-0 w-[calc(100%-2rem)] max-w-sm backdrop:bg-black/50 m-auto">
  <form method="dialog" class="p-5 flex flex-col gap-4">
    <div class="flex items-start gap-3"><span class="material-symbols-outlined text-clay text-[28px]">warning</span>
      <div><h2 class="text-title-md" id="confirm-title">Konfirmasi</h2><p class="text-body-md text-on-surface-variant mt-1" id="confirm-text"></p></div></div>
    <div class="flex gap-2 justify-end">
      <button value="cancel" class="h-12 px-5 rounded-xl bg-surface-container text-label-lg">Batal</button>
      <button value="ok" class="h-12 px-5 rounded-xl bg-clay text-white text-label-lg">Ya, lanjutkan</button></div>
  </form>
</dialog>

{{-- Lightbox --}}
<dialog id="lightbox" class="bg-transparent p-0 m-auto max-w-[95vw] max-h-[95vh]">
  <form method="dialog" class="relative"><img id="lightbox-img" alt="Foto bukti" class="max-w-[95vw] max-h-[90vh] rounded-xl">
    <button class="absolute top-2 right-2 w-11 h-11 rounded-full bg-black/60 text-white" aria-label="Tutup"><span class="material-symbols-outlined">close</span></button></form>
</dialog>

<script>
document.querySelectorAll('#toasts > div').forEach(t=>setTimeout(()=>t.remove(),5000));
window.asramaToast=(msg,tone)=>{const d=document.createElement('div');d.className='pointer-events-auto max-w-sm w-full rounded-xl px-4 py-3 shadow-lg text-body-md font-medium '+({error:'bg-clay text-white',warn:'bg-secondary-container text-on-secondary-container'}[tone]||'bg-primary-container text-white');d.textContent=msg;document.getElementById('toasts').appendChild(d);setTimeout(()=>d.remove(),5000)};
document.addEventListener('submit',e=>{const f=e.target;if(f.dataset.confirm&&!f.dataset.ok){e.preventDefault();const dlg=document.getElementById('confirm-dialog');document.getElementById('confirm-text').textContent=f.dataset.confirm;dlg.onclose=()=>{if(dlg.returnValue==='ok'){f.dataset.ok='1';f.requestSubmit()}};dlg.returnValue='';dlg.showModal();return}
 const b=f.querySelector('[data-loading]');if(b&&!f.dataset.noload){b.disabled=true;b.dataset.t=b.innerHTML;b.innerHTML='<span class="material-symbols-outlined animate-spin">progress_activity</span> Memproses...'}});
document.addEventListener('click',e=>{const a=e.target.closest('[data-lightbox]');if(a){e.preventDefault();document.getElementById('lightbox-img').src=a.dataset.lightbox;document.getElementById('lightbox').showModal()}});
</script>
@stack('scripts')
</body>
</html>
