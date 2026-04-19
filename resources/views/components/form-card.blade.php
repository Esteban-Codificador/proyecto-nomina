@props([
    'title' => null,
    'description' => null,
    'action',
    'method' => 'POST',
    'hasFiles' => false,
])

<form action="{{ $action }}" method="POST" {{ $hasFiles ? 'enctype=multipart/form-data' : '' }}>
    @csrf
    @if(!in_array(strtoupper($method), ['GET', 'POST'])) @method($method) @endif

    <div class="rounded-lg border border-[#E5E7EB] bg-white">
        @if($title)
            <div class="border-b border-[#E5E7EB] px-4 py-3">
                <h3 class="text-[13px] font-semibold text-gray-900">{{ $title }}</h3>
                @if($description)<p class="mt-0.5 text-[11px] text-gray-500">{{ $description }}</p>@endif
            </div>
        @endif
        <div class="px-4 py-4">
            <div class="grid grid-cols-1 gap-x-4 gap-y-3 sm:grid-cols-6">{{ $slot }}</div>
        </div>
        <div class="flex items-center justify-end gap-2 border-t border-[#E5E7EB] bg-[#F9FAFB] px-4 py-2.5">
            @if(isset($actions))
                {{ $actions }}
            @else
                <a href="{{ url()->previous() }}" class="rounded-[6px] border border-[#E5E7EB] bg-white px-3 py-[7px] text-[13px] font-medium text-gray-700 hover:bg-gray-50">Cancelar</a>
                <button type="submit" class="rounded-[6px] bg-[#0E55B9] px-3 py-[7px] text-[13px] font-medium text-white hover:bg-[#0A3F8A]">Guardar</button>
            @endif
        </div>
    </div>
</form>
