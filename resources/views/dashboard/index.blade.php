@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
    @if(!$hayEmpresas)
        {{-- Wizard de configuración inicial --}}
        <div class="mx-auto max-w-3xl">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Bienvenido al Sistema de Nomina</h2>
                <p class="mt-2 text-gray-500">Complete estos pasos para comenzar a usar el sistema.</p>
            </div>

            <div class="space-y-4">
                {{-- Paso 1: Crear Empresa --}}
                <div class="flex items-center gap-4 rounded-lg bg-white p-6 shadow">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-indigo-600 font-bold">1</div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900">Crear Empresa / Asociacion</h3>
                        <p class="text-sm text-gray-500">Configure la empresa o asociacion principal.</p>
                    </div>
                    <a href="{{ route('admin.tipos-empresa.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                        Crear Empresa
                    </a>
                </div>

                {{-- Paso 2: Crear Proyecto --}}
                <div class="flex items-center gap-4 rounded-lg bg-white p-6 shadow opacity-50">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-400 font-bold">2</div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-500">Crear Proyecto / Centro de Costo</h3>
                        <p class="text-sm text-gray-400">Agregue un proyecto o sede dentro de la empresa.</p>
                    </div>
                </div>

                {{-- Paso 3: Agregar Trabajadores --}}
                <div class="flex items-center gap-4 rounded-lg bg-white p-6 shadow opacity-50">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-400 font-bold">3</div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-500">Agregar Trabajadores</h3>
                        <p class="text-sm text-gray-400">Registre los empleados del proyecto.</p>
                    </div>
                </div>
            </div>
        </div>

    @elseif(!$empresaId)
        {{-- Sin empresa seleccionada --}}
        <div class="text-center py-12">
            <svg class="mx-auto size-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
            </svg>
            <h3 class="mt-4 text-lg font-semibold text-gray-900">Seleccione una empresa</h3>
            <p class="mt-2 text-sm text-gray-500">Debe seleccionar una empresa para ver el dashboard.</p>
            <a href="{{ route('seleccionar-empresa') }}" class="mt-4 inline-flex rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                Seleccionar Empresa
            </a>
        </div>

    @else
        {{-- Dashboard principal con empresa seleccionada --}}

        {{-- Buscador de empleados --}}
        <div class="mb-6" x-data="employeeSearch()">
            <div class="relative max-w-xl">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="size-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input type="text" x-model="query" @input.debounce.300ms="search()"
                       placeholder="Buscar empleado por nombre o documento..."
                       class="block w-full rounded-md border-0 py-2.5 pl-10 pr-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm">

                {{-- Resultados --}}
                <div x-show="results.length > 0" x-cloak
                     class="absolute z-10 mt-1 w-full rounded-md bg-white shadow-lg ring-1 ring-black/5">
                    <ul class="max-h-60 overflow-auto py-1">
                        <template x-for="r in results" :key="r.id">
                            <li>
                                <a :href="'/clientes/asociados/' + r.id"
                                   class="flex items-center gap-3 px-4 py-2 text-sm hover:bg-gray-50">
                                    <span class="font-medium text-gray-900" x-text="r.nombre"></span>
                                    <span class="text-gray-400" x-text="r.documento"></span>
                                </a>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
            <x-stats-card label="Empleados Activos" :value="$stats['empleados_activos'] ?? 0" color="indigo"
                icon='<svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>' />

            <x-stats-card label="Nominas del Mes" :value="$stats['nominas_mes'] ?? 0" color="green"
                icon='<svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75" /></svg>' />

            <x-stats-card label="Novedades Pendientes" :value="$stats['novedades_pendientes'] ?? 0" color="yellow"
                icon='<svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>' />

            <x-stats-card label="Contratos por Vencer" :value="$stats['contratos_por_vencer'] ?? 0" color="red"
                icon='<svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>' />
        </div>

        {{-- Widgets --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Contratos por vencer --}}
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-gray-900">Contratos proximos a vencer</h3>
                </div>
                @if($contratosVencer->isNotEmpty())
                    <ul class="divide-y divide-gray-200">
                        @foreach($contratosVencer as $contrato)
                            <li class="flex items-center justify-between px-6 py-3">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $contrato->asociado?->nombre_completo }}</p>
                                    <p class="text-xs text-gray-500">{{ $contrato->asociado?->documento }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-900">{{ $contrato->fecha_final?->format('d/m/Y') }}</p>
                                    @php $dias = now()->diffInDays($contrato->fecha_final, false); @endphp
                                    <x-badge :color="$dias <= 7 ? 'red' : ($dias <= 15 ? 'yellow' : 'blue')">
                                        {{ $dias }} dias
                                    </x-badge>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="px-6 py-8 text-center text-sm text-gray-500">No hay contratos proximos a vencer.</div>
                @endif
            </div>

            {{-- Novedades pendientes --}}
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h3 class="text-base font-semibold text-gray-900">Novedades pendientes</h3>
                </div>
                @if($novedadesPendientes->isNotEmpty())
                    <ul class="divide-y divide-gray-200">
                        @foreach($novedadesPendientes as $novedad)
                            <li class="flex items-center justify-between px-6 py-3">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $novedad->asociado?->nombre_completo }}</p>
                                    <p class="text-xs text-gray-500">{{ $novedad->tipoNovedad?->nombre }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">{{ $novedad->fecha_inicio?->format('d/m/Y') }}</p>
                                    <x-badge color="yellow">Pendiente</x-badge>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="px-6 py-8 text-center text-sm text-gray-500">No hay novedades pendientes.</div>
                @endif
            </div>
        </div>
    @endif

@endsection

@push('scripts')
<script>
function employeeSearch() {
    return {
        query: '',
        results: [],
        async search() {
            if (this.query.length < 2) { this.results = []; return; }
            try {
                const res = await fetch(`/dashboard/buscar-empleado?q=${encodeURIComponent(this.query)}`);
                this.results = await res.json();
            } catch { this.results = []; }
        }
    }
}
</script>
@endpush
