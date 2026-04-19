@props([
    'label',
    'name',
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'hint' => null,
    'prefix' => null,
    'span' => 'sm:col-span-3',
])

@php
    $hasError = $errors->has($name);
    $ringClass = $hasError ? 'border-red-300 focus:ring-red-500 focus:border-red-500' : 'border-[#E5E7EB] focus:ring-[#0E55B9] focus:border-[#0E55B9]';
@endphp

<div class="{{ $span }}">
    <label for="{{ $name }}" class="mb-1 block text-[12px] font-medium text-[#6B7280]">
        {{ $label }}@if($required) <span class="text-red-400">*</span>@endif
    </label>
    @if($prefix)
        <div class="flex">
            <span class="inline-flex items-center rounded-l-[6px] border border-r-0 border-[#E5E7EB] bg-[#F9FAFB] px-2.5 text-[13px] text-gray-500">{{ $prefix }}</span>
            <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}"
                {{ $required ? 'required' : '' }} {{ $disabled ? 'disabled' : '' }}
                {{ $attributes->merge(['class' => "block w-full rounded-r-[6px] border bg-white px-2.5 py-[7px] text-[13px] text-gray-900 {$ringClass} focus:ring-1 focus:outline-none disabled:bg-[#F9FAFB] disabled:text-gray-400"]) }}>
        </div>
    @else
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }} {{ $disabled ? 'disabled' : '' }}
            {{ $attributes->merge(['class' => "block w-full rounded-[6px] border bg-white px-2.5 py-[7px] text-[13px] text-gray-900 {$ringClass} focus:ring-1 focus:outline-none disabled:bg-[#F9FAFB] disabled:text-gray-400"]) }}>
    @endif
    @if($hint)<p class="mt-0.5 text-[11px] text-gray-400">{{ $hint }}</p>@endif
    @error($name)<p class="mt-0.5 text-[11px] text-red-500">{{ $message }}</p>@enderror
</div>
