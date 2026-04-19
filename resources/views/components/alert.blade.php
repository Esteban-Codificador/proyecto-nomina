@props([
    'type' => 'info',
    'dismissible' => false,
])

@php
    $s = match($type) {
        'success' => ['bg' => 'bg-green-50', 'text' => 'text-green-700', 'border' => 'border-green-200'],
        'error'   => ['bg' => 'bg-red-50', 'text' => 'text-red-700', 'border' => 'border-red-200'],
        'warning' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200'],
        default   => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200'],
    };
@endphp

<div {{ $attributes->merge(['class' => "rounded-[6px] border px-3 py-2 text-[13px] {$s['bg']} {$s['text']} {$s['border']}"]) }}
    @if($dismissible) x-data="{ show: true }" x-show="show" x-transition @endif>
    <div class="flex items-start justify-between gap-2">
        <div class="flex-1">{{ $slot }}</div>
        @if($dismissible)
            <button @click="show = false" class="shrink-0 opacity-60 hover:opacity-100"><svg class="size-4" viewBox="0 0 20 20" fill="currentColor"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg></button>
        @endif
    </div>
</div>
