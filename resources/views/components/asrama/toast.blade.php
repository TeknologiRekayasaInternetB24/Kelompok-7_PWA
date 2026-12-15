@props(['tone' => 'ok'])
<div role="status" class="pointer-events-auto max-w-sm w-full rounded-xl px-4 py-3 shadow-lg text-body-md font-medium {{ ['error' => 'bg-clay text-white', 'warn' => 'bg-secondary-container text-on-secondary-container'][$tone] ?? 'bg-primary-container text-white' }}">{{ $slot }}</div>
