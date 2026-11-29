@props([
    'label',
    'value' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-1 px-6 py-4 sm:flex-row sm:items-center sm:justify-between']) }}>
    <dt class="text-sm text-slate-500">{{ $label }}</dt>
    <dd class="text-sm font-medium text-[#2B2620] sm:text-right">
        @if ($slot->isNotEmpty())
            {{ $slot }}
        @else
            {{ filled($value) ? $value : '—' }}
        @endif
    </dd>
</div>
