@props([
    'headers' => [],
    'empty' => 'No se encontraron registros.',
])

<div class="rounded-lg border border-[#E5E7EB] bg-white">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-[#E5E7EB]">
            <thead class="bg-[#F9FAFB]">
                <tr>
                    @foreach($headers as $header)
                        <th scope="col" class="px-3 py-2 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500 {{ $header['class'] ?? '' }}">
                            @if(isset($header['sortable']) && $header['sortable'])
                                @php
                                    $currentSort = request('sort');
                                    $currentDir = request('direction', 'asc');
                                    $newDir = ($currentSort === $header['key'] && $currentDir === 'asc') ? 'desc' : 'asc';
                                @endphp
                                <a href="{{ request()->fullUrlWithQuery(['sort' => $header['key'], 'direction' => $newDir]) }}" class="group inline-flex items-center gap-0.5 hover:text-gray-700">
                                    {{ $header['label'] }}
                                    <svg class="size-3 {{ $currentSort === $header['key'] ? 'text-gray-700' : 'text-gray-300' }}" viewBox="0 0 20 20" fill="currentColor">
                                        @if($currentSort === $header['key'] && $currentDir === 'desc')
                                            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/>
                                        @else
                                            <path fill-rule="evenodd" d="M14.78 11.78a.75.75 0 0 1-1.06 0L10 8.06l-3.72 3.72a.75.75 0 0 1-1.06-1.06l4.25-4.25a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06Z" clip-rule="evenodd"/>
                                        @endif
                                    </svg>
                                </a>
                            @else
                                {{ $header['label'] }}
                            @endif
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E7EB]">{{ $slot }}</tbody>
        </table>
    </div>
    @if(isset($slot) && $slot->isEmpty())
        <div class="px-4 py-8 text-center text-[13px] text-gray-500">{{ $empty }}</div>
    @endif
</div>
@if(isset($pagination))<div class="mt-3">{{ $pagination }}</div>@endif
