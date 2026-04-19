@extends('layouts.app')

@section('page-title', 'Novedades')

@section('content')
    <x-page-header title="Novedades">
        <a href="{{ route('clientes.novedades.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Nueva Novedad</a>
    </x-page-header>

    <x-search-filter placeholder="Buscar por trabajador o descripcion...">
        <select name="tipo" class="rounded-md border-0 py-2 text-sm text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600">
            <option value="">Todos los tipos</option>
            @foreach($tipos as $tipo)
                <option value="{{ $tipo->id }}" {{ request('tipo') == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
            @endforeach
        </select>
        <select name="estado" class="rounded-md border-0 py-2 text-sm text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600">
            <option value="">Todos los estados</option>
            <option value="pendiente" {{ request('estado') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="aprobada" {{ request('estado') === 'aprobada' ? 'selected' : '' }}>Aprobada</option>
            <option value="rechazada" {{ request('estado') === 'rechazada' ? 'selected' : '' }}>Rechazada</option>
        </select>
    </x-search-filter>

    <x-data-table :headers="[
        ['label' => 'Trabajador', 'key' => 'asociado'],
        ['label' => 'Tipo', 'key' => 'tipo_novedad'],
        ['label' => 'Fecha Inicio', 'key' => 'fecha_inicio', 'sortable' => true],
        ['label' => 'Fecha Fin', 'key' => 'fecha_fin'],
        ['label' => 'Dias', 'key' => 'total_dias', 'class' => 'text-right'],
        ['label' => 'Estado', 'key' => 'estado'],
        ['label' => 'Acciones', 'key' => 'actions'],
    ]">
        @foreach($items as $item)
            <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                <td class="px-4 py-3">
                    <div class="text-sm font-medium text-gray-900">{{ $item->asociado?->apellidos }} {{ $item->asociado?->nombres }}</div>
                    <div class="text-xs text-gray-500">{{ $item->asociado?->documento }}</div>
                </td>
                <td class="px-4 py-3 text-sm">{{ $item->tipoNovedad?->nombre ?? '-' }}</td>
                <td class="px-4 py-3 text-sm">{{ $item->fecha_inicio?->format('d/m/Y') }}</td>
                <td class="px-4 py-3 text-sm">{{ $item->fecha_fin?->format('d/m/Y') ?? '-' }}</td>
                <td class="px-4 py-3 text-sm text-right">{{ $item->total_dias }}</td>
                <td class="px-4 py-3"><x-badge :color="$item->estado === 'pendiente' ? 'yellow' : ($item->estado === 'aprobada' ? 'green' : 'red')">{{ ucfirst($item->estado) }}</x-badge></td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <x-action-button :href="route('clientes.novedades.show', $item)" icon="view" />
                        <x-action-button :href="route('clientes.novedades.edit', $item)" icon="edit" />
                    </div>
                </td>
            </tr>
        @endforeach

        <x-slot:pagination>{{ $items->links() }}</x-slot:pagination>
    </x-data-table>
@endsection
