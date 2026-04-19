@props([
    'action',
    'title' => 'Eliminar registro',
    'message' => 'Esta accion no se puede deshacer.',
    'buttonLabel' => 'Eliminar',
])

<div x-data="{ open: false }">
    <button @click="open = true" type="button" {{ $attributes->merge(['class' => 'text-red-500 hover:text-red-700 text-[12px] font-medium']) }}>
        {{ $trigger ?? 'Eliminar' }}
    </button>
    <template x-teleport="body">
        <div x-show="open" x-cloak class="relative z-50">
            <div x-show="open" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/50"></div>
            <div class="fixed inset-0 z-10 flex items-center justify-center p-4">
                <div x-show="open" x-transition @click.away="open = false" class="w-full max-w-sm rounded-lg bg-white shadow-xl">
                    <div class="p-4">
                        <div class="flex items-start gap-3">
                            <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-red-50">
                                <svg class="size-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                            </div>
                            <div>
                                <h3 class="text-[13px] font-semibold text-gray-900">{{ $title }}</h3>
                                <p class="mt-1 text-[12px] text-gray-500">{{ $message }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-[#E5E7EB] bg-[#F9FAFB] px-4 py-2.5 rounded-b-lg">
                        <button @click="open = false" type="button" class="rounded-[6px] border border-[#E5E7EB] bg-white px-3 py-[6px] text-[13px] font-medium text-gray-700 hover:bg-gray-50">Cancelar</button>
                        <form action="{{ $action }}" method="POST">@csrf @method('DELETE')
                            <button type="submit" class="rounded-[6px] bg-red-600 px-3 py-[6px] text-[13px] font-medium text-white hover:bg-red-500">{{ $buttonLabel }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
