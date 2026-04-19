@props([
    'label',
    'name',
    'accept' => null,
    'required' => false,
    'hint' => null,
    'currentFile' => null,
    'span' => 'sm:col-span-3',
])

<div class="{{ $span }}">
    <label for="{{ $name }}" class="mb-1 block text-[12px] font-medium text-[#6B7280]">
        {{ $label }}@if($required) <span class="text-red-400">*</span>@endif
    </label>
    <input type="file" name="{{ $name }}" id="{{ $name }}" {{ $accept ? "accept={$accept}" : '' }} {{ $required ? 'required' : '' }}
        class="block w-full text-[13px] text-gray-500 file:mr-3 file:rounded-[6px] file:border-0 file:bg-[#EBF0FA] file:px-3 file:py-[6px] file:text-[12px] file:font-medium file:text-[#0E55B9] hover:file:bg-[#0E55B9]/20">
    @if($currentFile)<p class="mt-0.5 text-[11px] text-gray-400">Actual: {{ basename($currentFile) }}</p>@endif
    @if($hint)<p class="mt-0.5 text-[11px] text-gray-400">{{ $hint }}</p>@endif
    @error($name)<p class="mt-0.5 text-[11px] text-red-500">{{ $message }}</p>@enderror
</div>
