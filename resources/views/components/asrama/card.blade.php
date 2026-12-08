@props(['title' => null, 'icon' => null, 'dark' => false])
<section {{ $attributes->class(['rounded-2xl p-4 shadow-sm flex flex-col gap-3 min-w-0', $dark ? 'bg-primary-container text-on-primary' : 'bg-surface-container-lowest']) }}>
  @if($title)
  <div class="flex items-center gap-2">
    @if($icon)<div class="w-8 h-8 shrink-0 rounded-xl flex items-center justify-center {{ $dark ? 'bg-white/10 text-secondary-container' : 'bg-surface-container text-primary-container' }}"><span class="material-symbols-outlined text-[18px]">{{ $icon }}</span></div>@endif
    <h2 class="text-title-md flex-1 min-w-0">{{ $title }}</h2>
    @isset($action){{ $action }}@endisset
  </div>@endif
  {{ $slot }}
</section>
