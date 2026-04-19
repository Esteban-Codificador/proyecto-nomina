@extends('layouts.app')

@section('page-title', 'Detalle Novedad')

@section('content')
    <x-page-header title="Novedad #{{ $novedad->id }}" :description="$novedad->asociado?->nombre_completo">
        <a href="{{ route('clientes.novedades.edit', $novedad) }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Editar</a>
        <a href="{{ route('clientes.novedades.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Volver</a>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Informacion</h3></div>
            <div class="px-6 py-4">
                <dl class="grid grid-cols-2 gap-4">
                    <div><dt class="text-xs text-gray-500">Trabajador</dt><dd class="text-sm font-medium">{{ $novedad->asociado?->nombre_completo }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Tipo</dt><dd class="text-sm">{{ $novedad->tipoNovedad?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Fecha Inicio</dt><dd class="text-sm">{{ $novedad->fecha_inicio?->format('d/m/Y') }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Fecha Fin</dt><dd class="text-sm">{{ $novedad->fecha_fin?->format('d/m/Y') ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Total Dias</dt><dd class="text-sm font-medium">{{ $novedad->total_dias }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Estado</dt><dd><x-badge :color="$novedad->estado === 'pendiente' ? 'yellow' : ($novedad->estado === 'aprobada' ? 'green' : 'red')">{{ ucfirst($novedad->estado) }}</x-badge></dd></div>
                    <div><dt class="text-xs text-gray-500">Verificado</dt><dd><x-badge :color="$novedad->verificado ? 'green' : 'gray'">{{ $novedad->verificado ? 'Si' : 'No' }}</x-badge></dd></div>
                    <div><dt class="text-xs text-gray-500">Motivo Retiro</dt><dd class="text-sm">{{ $novedad->motivoRetiro?->nombre ?? '-' }}</dd></div>
                    @if($novedad->descripcion)
                        <div class="col-span-2"><dt class="text-xs text-gray-500">Descripcion</dt><dd class="text-sm mt-1">{{ $novedad->descripcion }}</dd></div>
                    @endif
                    @if($novedad->observaciones)
                        <div class="col-span-2"><dt class="text-xs text-gray-500">Observaciones</dt><dd class="text-sm mt-1">{{ $novedad->observaciones }}</dd></div>
                    @endif
                </dl>
            </div>
        </div>

        {{-- Cobros de incapacidad asociados --}}
        @if($novedad->cobrosIncapacidad->isNotEmpty())
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Cobros de Incapacidad</h3></div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">No. Incapacidad</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Dias Empresa</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Valor</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($novedad->cobrosIncapacidad as $cobro)
                        <tr>
                            <td class="px-4 py-3 text-sm">{{ $cobro->numero_incapacidad ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-right">{{ $cobro->dias_empresa_cubre }}</td>
                            <td class="px-4 py-3 text-sm text-right">${{ number_format($cobro->valor_empresa_cubre, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
@endsection
