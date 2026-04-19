@props([
    'name',
    'title' => '',
    'maxWidth' => 'lg',
])

@php
    $mw = ['sm' => 'sm:max-w-sm', 'md' => 'sm:max-w-md', 'lg' => 'sm:max-w-lg', 'xl' => 'sm:max-w-xl', '2xl' => 'sm:max-w-2xl'][$maxWidth] ?? 'sm:max-w-lg';
@endphp

<div x-data="{ open: false }" x-on:open-modal-{{ $name }}.window="open = true" x-on:close-modal-{{ $name }}.window="open = false" x-on:keydown.escape.window="open = false" {{ $attributes }}>
    @if(isset($trigger))<div @click="open = true">{{ $trigger }}</div>@endif
    <template x-teleport="body">
        <div x-show="open" x-cloak class="relative z-50">
            <div x-show="open" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/50"></div>
            <div class="fixed inset-0 z-10 flex items-center justify-center p-4">
                <div x-show="open" x-transition @click.away="open = false" class="w-full {{ $mw }} rounded-lg bg-white shadow-xl">
                    @if($title)
                        <div class="flex items-center justify-between border-b border-[#E5E7EB] px-4 py-3">
                            <h3 class="text-[13px] font-semibold text-gray-900">{{ $title }}</h3>
                            <button @click="open = false" class="text-gray-400 hover:text-gray-600"><svg class="size-4" viewBox="0 0 20 20" fill="currentColor"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg></button>
                        </div>
                    @endif
                    <div class="px-4 py-3">{{ $slot }}</div>
                    @if(isset($footer))<div class="flex justify-end gap-2 border-t border-[#E5E7EB] bg-[#F9FAFB] px-4 py-2.5 rounded-b-lg">{{ $footer }}</div>@endif
                </div>
            </div>
        </div>
    </template>
</div>
