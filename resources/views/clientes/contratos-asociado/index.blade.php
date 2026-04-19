@extends('layouts.app')

@section('page-title', 'Contratos')

@section('content')
    <x-page-header title="Contratos de Trabajadores">
        <a href="{{ route('clientes.contratos-asociado.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Nuevo Contrato</a>
    </x-page-header>

    <x-search-filter placeholder="Buscar por trabajador...">
        <select name="estado" class="rounded-md border-0 py-2 text-sm text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600">
            <option value="">Todos los estados</option>
            <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
            <option value="liquidado" {{ request('estado') === 'liquidado' ? 'selected' : '' }}>Liquidado</option>
        </select>
    </x-search-filter>

    <x-data-table :headers="[
        ['label' => 'Trabajador', 'key' => 'asociado'],
        ['label' => 'Tipo Contrato', 'key' => 'tipo'],
        ['label' => 'Inicio', 'key' => 'fecha_inicio', 'sortable' => true],
        ['label' => 'Fin', 'key' => 'fecha_final'],
        ['label' => 'Sueldo', 'key' => 'sueldo_base', 'class' => 'text-right'],
        ['label' => 'Estado', 'key' => 'estado'],
        ['label' => 'Acciones', 'key' => 'actions'],
    ]">
        @foreach($items as $item)
            <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                <td class="px-4 py-3">
                    <div><span class="text-sm font-medium text-gray-900">{{ $item->asociado?->apellidos }} {{ $item->asociado?->nombres }}</span></div>
                    <div class="text-xs text-gray-500">{{ $item->asociado?->documento }}</div>
                </td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->tipoContratoLaboral?->nombre ?? '-' }}</td>
                <td class="px-4 py-3 text-sm">{{ $item->fecha_inicio->format('d/m/Y') }}</td>
                <td class="px-4 py-3 text-sm">{{ $item->indefinido ? 'Indefinido' : ($item->fecha_final?->format('d/m/Y') ?? '-') }}</td>
                <td class="px-4 py-3 text-sm text-right font-medium">${{ number_format($item->sueldo_base, 0, ',', '.') }}</td>
                <td class="px-4 py-3"><x-badge :color="$item->estado === 'activo' ? 'green' : ($item->estado === 'liquidado' ? 'red' : 'gray')">{{ ucfirst($item->estado) }}</x-badge></td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <x-action-button :href="route('clientes.contratos-asociado.show', $item)" icon="view" />
                        <x-action-button :href="route('clientes.contratos-asociado.edit', $item)" icon="edit" />
                    </div>
                </td>
            </tr>
        @endforeach

        <x-slot:pagination>{{ $items->links() }}</x-slot:pagination>
    </x-data-table>
@endsection
