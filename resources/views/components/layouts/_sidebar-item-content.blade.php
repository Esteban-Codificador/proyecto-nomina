@if($hasChildren)
    <li x-data="{ expanded: {{ $isActive ? 'true' : 'false' }} }">
        <button @click="expanded = !expanded" type="button"
                class="group flex w-full items-center gap-x-2 rounded-md px-2 py-1.5 text-[13px] font-medium {{ $isActive ? 'bg-[#EBF0FA] text-[#0E55B9]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            @if($icon) {!! $icon !!} @endif
            <span class="flex-1 text-left">{{ $label }}</span>
            <svg :class="expanded ? 'rotate-90' : ''" class="size-3.5 shrink-0 text-gray-400 transition-transform duration-150" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
            </svg>
        </button>
        <ul x-show="expanded" x-collapse class="mt-0.5 space-y-0.5 pl-[26px]">
            {{ $children }}
        </ul>
    </li>
@else
    <li>
        <a href="{{ $href }}"
           class="group flex items-center gap-x-2 rounded-md px-2 py-1.5 text-[13px] font-medium transition-colors {{ $isActive ? 'border-l-2 border-[#0E55B9] bg-[#EBF0FA] text-[#0E55B9]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            @if($icon) {!! $icon !!} @endif
            {{ $label }}
        </a>
    </li>
@endif
