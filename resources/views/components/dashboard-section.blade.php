@props(['title'])

<h2 class="text-2xl font-semibold mt-10 mb-4 text-gray-800">{{ $title }}</h2>
<div class="overflow-hidden rounded-xl shadow-lg border border-gray-200">
    <table class="min-w-full bg-white">
        {{ $slot }}
    </table>
</div>
