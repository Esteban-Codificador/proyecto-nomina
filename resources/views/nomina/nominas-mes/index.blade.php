@extends('layouts.app')

@section('page-title', 'Nomina Mensual')

@section('content')
    <x-page-header title="Nomina Mensual" description="Gestion de periodos de nomina.">
        <a href="{{ route('nomina.nominas-mes.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Nueva Nomina</a>
    </x-page-header>

    {{-- Selector de año --}}
    <div class="mb-4 flex items-center gap-3">
        <label class="text-sm font-medium text-gray-700">Ano:</label>
        <div class="flex gap-1">
            @foreach($anios as $a)
                <a href="{{ route('nomina.nominas-mes.index', ['anio' => $a]) }}"
                   class="rounded-md px-3 py-1.5 text-sm font-medium {{ $a == $anio ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50' }}">
                    {{ $a }}
                </a>
            @endforeach
        </div>
    </div>

    <x-data-table :headers="[
        ['label' => 'Periodo', 'key' => 'periodo'],
        ['label' => 'Secuencia', 'key' => 'secuencia'],
        ['label' => 'Contrato Empresa', 'key' => 'contrato'],
        ['label' => 'Fecha Pago', 'key' => 'fecha_pago'],
        ['label' => 'PILA', 'key' => 'pila_pagada'],
        ['label' => 'Acciones', 'key' => 'actions'],
    ]">
        @foreach($items as $item)
            <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                <td class="px-4 py-3">
                    <span class="text-sm font-semibold text-gray-900">{{ $item->anio }}-{{ str_pad($item->mes, 2, '0', STR_PAD_LEFT) }}</span>
                </td>
                <td class="px-4 py-3 text-sm text-gray-500">#{{ $item->secuencia }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->contratoEmpresa?->numero ?? '-' }}</td>
                <td class="px-4 py-3 text-sm">{{ $item->fecha_pago?->format('d/m/Y') ?? '-' }}</td>
                <td class="px-4 py-3"><x-badge :color="$item->pila_pagada ? 'green' : 'yellow'">{{ $item->pila_pagada ? 'Pagada' : 'Pendiente' }}</x-badge></td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <x-action-button :href="route('nomina.nominas-mes.show', $item)" icon="view">Ver</x-action-button>
                        <x-action-button :href="route('nomina.nominas-mes.edit', $item)" icon="edit">Editar</x-action-button>
                    </div>
                </td>
            </tr>
        @endforeach
        <x-slot:pagination>{{ $items->links() }}</x-slot:pagination>
    </x-data-table>
@endsection
