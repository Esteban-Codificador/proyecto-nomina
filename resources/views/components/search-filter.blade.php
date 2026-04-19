@props([
    'action' => null,
    'placeholder' => 'Buscar...',
])

<div class="mb-3">
    <form action="{{ $action ?? request()->url() }}" method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-end">
        <div class="flex-1">
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5">
                    <svg class="size-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" /></svg>
                </div>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ $placeholder }}"
                    class="block w-full rounded-[6px] border border-[#E5E7EB] bg-white py-[7px] pl-8 pr-3 text-[13px] text-gray-900 focus:border-[#0E55B9] focus:ring-1 focus:ring-[#0E55B9] focus:outline-none">
            </div>
        </div>
        {{ $slot }}
        <div class="flex gap-1.5">
            <button type="submit" class="rounded-[6px] bg-[#0E55B9] px-3 py-[7px] text-[13px] font-medium text-white hover:bg-[#0A3F8A]">Buscar</button>
            @if(request()->hasAny(['search', 'sort', 'direction']) || $slot->isNotEmpty())
                <a href="{{ request()->url() }}" class="rounded-[6px] border border-[#E5E7EB] bg-white px-3 py-[7px] text-[13px] font-medium text-gray-700 hover:bg-gray-50">Limpiar</a>
            @endif
        </div>
    </form>
</div>
