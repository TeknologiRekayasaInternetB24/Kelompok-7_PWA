@props(['icon' => 'inbox', 'title', 'text' => null])
<div {{ $attributes->class(['flex flex-col items-center text-center gap-2 py-8 px-4 text-on-surface-variant']) }}>
  <span class="material-symbols-outlined text-[40px] text-outline">{{ $icon }}</span>
  <p class="text-title-md text-on-surface">{{ $title }}</p>
  @if($text)<p class="text-body-md max-w-xs">{{ $text }}</p>@endif
  {{ $slot }}
</div>
