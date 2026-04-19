@extends('layouts.app')

@section('page-title', 'Trabajadores')

@section('content')
    <x-page-header title="Trabajadores" description="Gestion de empleados y asociados.">
        <a href="{{ route('clientes.asociados.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            Agregar Trabajador
        </a>
    </x-page-header>

    <x-search-filter placeholder="Buscar por nombre o documento..." />

    <x-data-table :headers="[
        ['label' => 'Documento', 'key' => 'documento', 'sortable' => true],
        ['label' => 'Nombre', 'key' => 'apellidos', 'sortable' => true],
        ['label' => 'Telefono', 'key' => 'telefono_movil'],
        ['label' => 'EPS', 'key' => 'eps'],
        ['label' => 'AFP', 'key' => 'afp'],
        ['label' => 'Verificado', 'key' => 'verificado'],
        ['label' => 'Acciones', 'key' => 'actions'],
    ]">
        @foreach($items as $item)
            <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                <td class="px-4 py-3 text-sm font-mono text-gray-900">{{ $item->documento }}</td>
                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $item->apellidos }} {{ $item->nombres }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->telefono_movil ?? $item->telefono ?? '-' }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->eps?->nombre ?? '-' }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->afp?->nombre ?? '-' }}</td>
                <td class="px-4 py-3">
                    <x-badge :color="$item->verificado ? 'green' : 'yellow'">{{ $item->verificado ? 'Si' : 'Pendiente' }}</x-badge>
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <x-action-button :href="route('clientes.asociados.show', $item)" icon="view">Ver</x-action-button>
                        <x-action-button :href="route('clientes.asociados.edit', $item)" icon="edit">Editar</x-action-button>
                    </div>
                </td>
            </tr>
        @endforeach

        <x-slot:pagination>{{ $items->links() }}</x-slot:pagination>
    </x-data-table>
@endsection
