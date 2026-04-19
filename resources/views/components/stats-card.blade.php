@props([
    'label',
    'value',
    'icon' => null,
    'href' => null,
    'color' => 'indigo',
])

@php
    $tag = $href ? 'a' : 'div';
    $iconColors = [
        'indigo' => 'bg-[#EBF0FA] text-[#0E55B9]',
        'green' => 'bg-green-50 text-green-600',
        'red' => 'bg-red-50 text-red-600',
        'yellow' => 'bg-amber-50 text-amber-600',
    ];
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif class="rounded-lg border border-[#E5E7EB] bg-white px-3.5 py-3 {{ $href ? 'hover:shadow-sm transition-shadow' : '' }}">
    <div class="flex items-center gap-3">
        @if($icon)
            <div class="flex size-8 shrink-0 items-center justify-center rounded-md {{ $iconColors[$color] ?? $iconColors['indigo'] }}">{!! $icon !!}</div>
        @endif
        <div>
            <p class="text-[11px] font-medium text-gray-500">{{ $label }}</p>
            <p class="text-xl font-semibold text-gray-900">{{ $value }}</p>
        </div>
    </div>
</{{ $tag }}>
