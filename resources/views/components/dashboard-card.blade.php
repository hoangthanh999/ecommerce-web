@props(['title', 'value', 'color'])

<div class="p-5 rounded-xl shadow-md text-white bg-gradient-to-r {{ $color }}">
    <p class="text-sm">{{ $title }}</p>
    <p class="text-3xl font-bold mt-2">{{ $value }}</p>
</div>
