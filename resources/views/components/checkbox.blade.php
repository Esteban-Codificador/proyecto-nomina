@props([
    'label',
    'name',
    'value' => '1',
    'checked' => false,
    'disabled' => false,
    'hint' => null,
    'span' => 'sm:col-span-3',
])

<div class="{{ $span }}">
    <label for="{{ $name }}" class="flex cursor-pointer items-center gap-2 rounded-[6px] border border-[#E5E7EB] bg-white px-2.5 py-[7px] transition-colors hover:border-[#0E55B9]/30 has-[:checked]:border-[#0E55B9]/40 has-[:checked]:bg-[#EBF0FA]">
        <input type="hidden" name="{{ $name }}" value="0">
        <input type="checkbox" name="{{ $name }}" id="{{ $name }}" value="{{ $value }}"
            {{ old($name, $checked) ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }}
            class="size-3.5 rounded border-gray-300 text-[#0E55B9] focus:ring-[#0E55B9] disabled:opacity-50">
        <span class="text-[13px] font-medium text-gray-700">{{ $label }}</span>
    </label>
    @if($hint)<p class="mt-0.5 text-[11px] text-gray-400">{{ $hint }}</p>@endif
    @error($name)<p class="mt-0.5 text-[11px] text-red-500">{{ $message }}</p>@enderror
</div>
