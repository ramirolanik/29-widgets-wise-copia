<div class="flex items-center py-3 px-5">
    <div class="w-6 text-sky-500">
        {{ $slot }}
    </div>
    <div class="ml-3 flex-1 text-sm font-semibold text-sky-700 uppercase">{{ $label }}</div>
    <div class="text-sm text-sky-600">{{ $value }}</div>
</div>
