@props(['lines' => 3])
<div class="flex flex-col gap-2" aria-hidden="true">@for($i = 0; $i < $lines; $i++)<div class="sk h-4" style="width: {{ 100 - $i * 12 }}%"></div>@endfor</div>
