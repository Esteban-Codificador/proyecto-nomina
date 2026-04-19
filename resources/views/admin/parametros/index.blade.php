@extends('layouts.app')

@section('page-title', 'Parametros del Sistema')

@section('content')
    <x-page-header title="Parametros del Sistema" description="Configuraciones globales del sistema.">
        <a href="{{ route('admin.parametros.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            Crear Parametro
        </a>
    </x-page-header>

    <x-search-filter placeholder="Buscar parametro...">
        <select name="group" class="rounded-md border-0 py-2 text-sm text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600">
            <option value="">Todos los grupos</option>
            @foreach($groups as $group)
                <option value="{{ $group }}" {{ request('group') === $group ? 'selected' : '' }}>{{ ucfirst($group) }}</option>
            @endforeach
        </select>
    </x-search-filter>

    <x-data-table :headers="[
        ['label' => 'Clave', 'key' => 'key', 'sortable' => true],
        ['label' => 'Valor', 'key' => 'value'],
        ['label' => 'Grupo', 'key' => 'group', 'sortable' => true],
        ['label' => 'Tipo', 'key' => 'type'],
        ['label' => 'Descripcion', 'key' => 'description'],
        ['label' => 'Acciones', 'key' => 'actions'],
    ]">
        @foreach($items as $item)
            <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                <td class="px-4 py-3 text-sm font-mono font-medium text-gray-900">{{ $item->key }}</td>
                <td class="px-4 py-3 text-sm text-gray-900">{{ Str::limit($item->value, 40) }}</td>
                <td class="px-4 py-3"><x-badge color="blue">{{ $item->group }}</x-badge></td>
                <td class="px-4 py-3"><x-badge color="gray">{{ $item->type }}</x-badge></td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->description }}</td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <x-action-button :href="route('admin.parametros.edit', $item)" icon="edit">Editar</x-action-button>
                        <x-confirm-delete :action="route('admin.parametros.destroy', $item)" />
                    </div>
                </td>
            </tr>
        @endforeach

        <x-slot:pagination>{{ $items->links() }}</x-slot:pagination>
    </x-data-table>
@endsection
