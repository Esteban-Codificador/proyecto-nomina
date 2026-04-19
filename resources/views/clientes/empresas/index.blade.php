@extends('layouts.app')

@section('page-title', 'Empresas / Proyectos')

@section('content')
    <x-page-header title="Empresas / Proyectos" description="Gestion de empresas cliente y centros de costo.">
        <a href="{{ route('clientes.empresas.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Crear Empresa</a>
    </x-page-header>

    <x-search-filter placeholder="Buscar por nombre o NIT..." />

    <x-data-table :headers="[
        ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
        ['label' => 'NIT', 'key' => 'nit'],
        ['label' => 'Razon Social', 'key' => 'razon_social'],
        ['label' => 'Telefono', 'key' => 'telefono'],
        ['label' => 'Acciones', 'key' => 'actions'],
    ]">
        @foreach($items as $item)
            <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $item->nombre }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->nit ?? '-' }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ Str::limit($item->razon_social, 40) ?? '-' }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->telefono ?? '-' }}</td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <x-action-button :href="route('clientes.empresas.show', $item)" icon="view">Ver</x-action-button>
                        <x-action-button :href="route('clientes.empresas.edit', $item)" icon="edit">Editar</x-action-button>
                    </div>
                </td>
            </tr>
        @endforeach
        <x-slot:pagination>{{ $items->links() }}</x-slot:pagination>
    </x-data-table>
@endsection
