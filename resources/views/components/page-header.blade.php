@props([
    'title',
    'description' => null,
])

<div class="mb-4 sm:flex sm:items-center sm:justify-between">
    <div>
        <h1 class="text-lg font-semibold text-gray-900">{{ $title }}</h1>
        @if($description)<p class="mt-0.5 text-[12px] text-gray-500">{{ $description }}</p>@endif
    </div>
    @if($slot->isNotEmpty())
        <div class="mt-2 flex gap-1.5 sm:mt-0">{{ $slot }}</div>
    @endif
</div>
