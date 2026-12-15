@props(['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null])
@php $id = 'f-'.$name.'-'.substr(md5($label.$name), 0, 4); @endphp
<div class="flex flex-col gap-1.5">
  <label for="{{ $id }}" class="text-label-lg text-on-surface">{{ $label }}</label>
  <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" {{ $attributes->merge(['class' => 'h-12 w-full rounded-xl border bg-surface-container-lowest px-4 text-body-lg '.($errors->has($name) ? 'border-clay' : 'border-outline-variant')]) }}
    @if($errors->has($name)) aria-invalid="true" aria-describedby="{{ $id }}-err" @endif>
  @if($hint)<p class="text-body-sm text-on-surface-variant">{{ $hint }}</p>@endif
  @error($name)<p id="{{ $id }}-err" class="text-body-sm text-clay font-medium">{{ $message }}</p>@enderror
</div>
