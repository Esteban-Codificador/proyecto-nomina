@extends('layouts.app')

@section('page-title', $title)

@section('content')
    <x-page-header :title="$title">
        <a href="{{ route("{$routePrefix}.create") }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            Crear {{ $title }}
        </a>
    </x-page-header>

    <x-search-filter placeholder="Buscar {{ strtolower($title) }}..." />

    <x-data-table :headers="$headers">
        @forelse($items as $item)
            <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                @foreach($headers as $header)
                    <td class="px-4 py-3 text-sm {{ $header['class'] ?? '' }}">
                        @if($header['key'] === 'actions')
                            <div class="flex items-center gap-3">
                                <x-action-button :href="route($routePrefix . '.edit', $item->id)" icon="edit">Editar</x-action-button>
                                <x-confirm-delete :action="route($routePrefix . '.destroy', $item->id)" />
                            </div>
                        @elseif(isset($header['badge']))
                            <x-badge :color="data_get($item, $header['key']) ? 'green' : 'gray'">
                                {{ data_get($item, $header['key']) ? 'Si' : 'No' }}
                            </x-badge>
                        @elseif(isset($header['relation']))
                            {{ data_get($item, $header['relation']) ?? '-' }}
                        @elseif(isset($header['format']) && $header['format'] === 'decimal')
                            {{ number_format(data_get($item, $header['key']), $header['decimals'] ?? 2, ',', '.') }}
                        @else
                            {{ data_get($item, $header['key']) ?? '-' }}
                        @endif
                    </td>
                @endforeach
            </tr>
        @empty
        @endforelse

        <x-slot:pagination>{{ $items->links() }}</x-slot:pagination>
    </x-data-table>
@endsection
