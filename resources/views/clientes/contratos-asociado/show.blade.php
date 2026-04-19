@extends('layouts.app')

@section('page-title', 'Detalle Contrato')

@section('content')
    <x-page-header title="Contrato #{{ $item->id }}" :description="$item->asociado?->nombre_completo">
        <a href="{{ route('clientes.contratos-asociado.edit', $item) }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Editar</a>
        <a href="{{ route('clientes.contratos-asociado.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Volver</a>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            {{-- Datos del contrato --}}
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Datos del Contrato</h3></div>
                <div class="px-6 py-4">
                    <dl class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                        <div><dt class="text-xs text-gray-500">Trabajador</dt><dd class="text-sm font-medium">{{ $item->asociado?->nombre_completo }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Documento</dt><dd class="text-sm">{{ $item->asociado?->documento }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Tipo Contrato</dt><dd class="text-sm">{{ $item->tipoContratoLaboral?->nombre ?? '-' }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Fecha Inicio</dt><dd class="text-sm">{{ $item->fecha_inicio->format('d/m/Y') }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Fecha Final</dt><dd class="text-sm">{{ $item->indefinido ? 'Indefinido' : ($item->fecha_final?->format('d/m/Y') ?? '-') }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Estado</dt><dd><x-badge :color="$item->estado === 'activo' ? 'green' : 'gray'">{{ ucfirst($item->estado) }}</x-badge></dd></div>
                        <div><dt class="text-xs text-gray-500">Sueldo Base</dt><dd class="text-sm font-bold">${{ number_format($item->sueldo_base, 0, ',', '.') }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Compensacion</dt><dd class="text-sm">${{ number_format($item->compensacion_basica, 0, ',', '.') }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Salario Integral</dt><dd><x-badge :color="$item->salario_integral ? 'green' : 'gray'">{{ $item->salario_integral ? 'Si' : 'No' }}</x-badge></dd></div>
                        <div><dt class="text-xs text-gray-500">Nivel Riesgo</dt><dd class="text-sm">{{ $item->nivelRiesgo?->nivel ?? '-' }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Tipo Labor</dt><dd class="text-sm">{{ $item->tipoLabor?->nombre ?? '-' }}</dd></div>
                        <div><dt class="text-xs text-gray-500">Vinculacion</dt><dd class="text-sm">{{ $item->tipoVinculacion?->nombre ?? '-' }}</dd></div>
                    </dl>
                </div>
            </div>

            {{-- Novedades del contrato --}}
            @if($item->novedades->isNotEmpty())
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Novedades</h3></div>
                <ul class="divide-y divide-gray-200">
                    @foreach($item->novedades as $nov)
                        <li class="flex items-center justify-between px-6 py-3">
                            <div>
                                <span class="text-sm">{{ $nov->tipoNovedad?->nombre }}</span>
                                <span class="ml-2 text-xs text-gray-500">{{ $nov->fecha_inicio?->format('d/m/Y') }}</span>
                            </div>
                            <x-badge :color="$nov->estado === 'pendiente' ? 'yellow' : 'green'">{{ ucfirst($nov->estado) }}</x-badge>
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>

        {{-- Historial de cambios --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-sm font-semibold text-gray-900">Historial de Cambios</h3></div>
            @if($item->historial->isNotEmpty())
                <ul class="divide-y divide-gray-200">
                    @foreach($item->historial as $log)
                        <li class="px-6 py-2">
                            <div class="flex items-center justify-between">
                                <x-badge :color="$log->action === 'create' ? 'green' : 'blue'">{{ $log->action }}</x-badge>
                                <span class="text-xs text-gray-400">{{ $log->created_at->format('d/m H:i') }}</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">{{ $log->user?->name ?? 'Sistema' }}</p>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="px-6 py-8 text-center text-xs text-gray-500">Sin historial.</div>
            @endif
        </div>
    </div>
@endsection
