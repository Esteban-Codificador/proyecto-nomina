<div class="flex grow flex-col overflow-y-auto border-r border-[#E5E7EB] bg-white">
    <div class="flex h-12 shrink-0 items-center border-b border-[#E5E7EB] px-4">
        <img src="{{ asset('images/logo-nomina.svg') }}" alt="Nomina" class="h-6">
    </div>

    @auth
    <div class="mx-3 mt-3 rounded-md border border-[#E5E7EB] bg-[#F9FAFB] px-2.5 py-2">
        <p class="text-[12px] font-semibold text-gray-800">{{ auth()->user()->name }}</p>
        <p class="text-[11px] text-gray-500">{{ auth()->user()->document_number }}</p>
    </div>
    @endauth

    <nav class="mt-3 flex flex-1 flex-col px-2 pb-3">
        <ul role="list" class="space-y-0.5">
            @php $current = request()->route()?->getName(); @endphp

            @foreach([
                ['route' => 'trabajador.dashboard', 'label' => 'Inicio', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />'],
                ['route' => 'trabajador.desprendibles', 'label' => 'Desprendibles', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />'],
                ['route' => 'trabajador.certificados', 'label' => 'Certificados', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />'],
                ['route' => 'trabajador.vacaciones', 'label' => 'Vacaciones', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />'],
                ['route' => 'trabajador.turnos', 'label' => 'Turnos', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />'],
                ['route' => 'trabajador.perfil', 'label' => 'Mi Perfil', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />'],
            ] as $item)
                @php $active = $current === $item['route'] || str_starts_with($current, $item['route']); @endphp
                <li>
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-2 rounded-md px-2 py-1.5 text-[13px] font-medium transition-colors {{ $active ? 'border-l-2 border-[#0E55B9] bg-[#EBF0FA] text-[#0E55B9]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">{!! $item['icon'] !!}</svg>
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</div>
