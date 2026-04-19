@props([
    'color' => 'gray',
])

@php
    $colors = [
        'green'  => 'bg-green-50 text-green-700',
        'red'    => 'bg-red-50 text-red-700',
        'yellow' => 'bg-amber-50 text-amber-700',
        'blue'   => 'bg-blue-50 text-blue-700',
        'indigo' => 'bg-[#EBF0FA] text-[#0E55B9]',
        'gray'   => 'bg-gray-100 text-gray-600',
        'teal'   => 'bg-teal-50 text-teal-700',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium ' . ($colors[$color] ?? $colors['gray'])]) }}>{{ $slot }}</span>
