@props(['tone' => 'neutral'])
@php $c = ['ok' => 'bg-pine/15 text-pine', 'warn' => 'bg-secondary-fixed text-on-secondary-fixed', 'bad' => 'bg-tertiary-fixed text-on-tertiary-fixed-variant', 'neutral' => 'bg-surface-container text-primary-container'][$tone] ?? 'bg-surface-container text-primary-container'; @endphp
<span {{ $attributes->class(['inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm whitespace-nowrap', $c]) }}>{{ $slot }}</span>
