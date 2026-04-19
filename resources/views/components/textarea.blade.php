@props([
    'label',
    'name',
    'value' => null,
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'rows' => 3,
    'hint' => null,
    'span' => 'sm:col-span-6',
])

@php
    $hasError = $errors->has($name);
    $ringClass = $hasError ? 'border-red-300 focus:ring-red-500' : 'border-[#E5E7EB] focus:ring-[#0E55B9]';
@endphp

<div class="{{ $span }}">
    <label for="{{ $name }}" class="mb-1 block text-[12px] font-medium text-[#6B7280]">
        {{ $label }}@if($required) <span class="text-red-400">*</span>@endif
    </label>
    <textarea name="{{ $name }}" id="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }} {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => "block w-full rounded-[6px] border bg-white px-2.5 py-[7px] text-[13px] text-gray-900 {$ringClass} focus:ring-1 focus:outline-none disabled:bg-[#F9FAFB]"]) }}
    >{{ old($name, $value) }}</textarea>
    @if($hint)<p class="mt-0.5 text-[11px] text-gray-400">{{ $hint }}</p>@endif
    @error($name)<p class="mt-0.5 text-[11px] text-red-500">{{ $message }}</p>@enderror
</div>
