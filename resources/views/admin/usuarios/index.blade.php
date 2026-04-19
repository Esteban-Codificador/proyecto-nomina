@extends('layouts.app')

@section('page-title', 'Usuarios')

@section('content')
    <x-page-header title="Usuarios y Roles" description="Gestion de usuarios del sistema.">
        <a href="{{ route('admin.usuarios.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            Crear Usuario
        </a>
    </x-page-header>

    <x-search-filter placeholder="Buscar por nombre, email o documento..." />

    <x-data-table :headers="[
        ['label' => 'Nombre', 'key' => 'name', 'sortable' => true],
        ['label' => 'Email', 'key' => 'email', 'sortable' => true],
        ['label' => 'Documento', 'key' => 'document_number'],
        ['label' => 'Roles', 'key' => 'roles'],
        ['label' => 'Estado', 'key' => 'is_active'],
        ['label' => 'Acciones', 'key' => 'actions'],
    ]">
        @foreach($items as $item)
            <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $item->name }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->email }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->document_number ?? '-' }}</td>
                <td class="px-4 py-3">
                    <div class="flex flex-wrap gap-1">
                        @foreach($item->roles as $role)
                            <x-badge color="indigo">{{ $role->name }}</x-badge>
                        @endforeach
                    </div>
                </td>
                <td class="px-4 py-3">
                    <x-badge :color="$item->is_active ? 'green' : 'red'">{{ $item->is_active ? 'Activo' : 'Inactivo' }}</x-badge>
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <x-action-button :href="route('admin.usuarios.show', $item)" icon="view">Ver</x-action-button>
                        <x-action-button :href="route('admin.usuarios.edit', $item)" icon="edit">Editar</x-action-button>
                        @if($item->id !== auth()->id())
                            <x-confirm-delete :action="route('admin.usuarios.destroy', $item)" />
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach

        <x-slot:pagination>{{ $items->links() }}</x-slot:pagination>
    </x-data-table>
@endsection
