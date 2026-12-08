@props(['variant' => 'primary', 'href' => null, 'icon' => null, 'type' => 'button'])
@php
  $v = ['primary' => 'bg-primary-container text-white', 'accent' => 'bg-secondary-container text-on-secondary-container', 'danger' => 'bg-clay text-white', 'soft' => 'bg-surface-container text-primary-container', 'ghost' => 'border border-outline-variant text-primary-container'][$variant] ?? '';
  $cls = 'inline-flex items-center justify-center gap-2 min-h-12 px-5 rounded-xl text-label-lg font-semibold active:scale-95 transition disabled:opacity-50 disabled:cursor-not-allowed '.$v;
@endphp
@if($href)
<a href="{{ $href }}" {{ $attributes->merge(['class' => $cls]) }}>@if($icon)<span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>@endif{{ $slot }}</a>
@else
<button type="{{ $type }}" {{ $attributes->merge(['class' => $cls]) }}>@if($icon)<span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>@endif{{ $slot }}</button>
@endif
