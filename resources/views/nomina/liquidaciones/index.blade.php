@extends('layouts.app')

@section('page-title', 'Liquidaciones')

@section('content')
    <x-page-header title="Liquidaciones" description="Liquidaciones individuales de contratos.">
        <a href="{{ route('nomina.liquidaciones.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Nueva Liquidacion</a>
    </x-page-header>

    <x-search-filter placeholder="Buscar por trabajador..." />

    <x-data-table :headers="[
        ['label' => 'Trabajador', 'key' => 'asociado'],
        ['label' => 'Periodo', 'key' => 'periodo'],
        ['label' => 'Total Neto', 'key' => 'total_neto', 'class' => 'text-right'],
        ['label' => 'Estado', 'key' => 'estado'],
        ['label' => 'Pagada', 'key' => 'pagada'],
        ['label' => 'Acciones', 'key' => 'actions'],
    ]">
        @foreach($items as $item)
            <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                <td class="px-4 py-3">
                    <div class="text-sm font-medium text-gray-900">{{ $item->asociado?->nombre_completo }}</div>
                    <div class="text-xs text-gray-500">{{ $item->asociado?->documento }}</div>
                </td>
                <td class="px-4 py-3 text-sm">{{ $item->fecha_inicio->format('d/m/Y') }} - {{ $item->fecha_final->format('d/m/Y') }}</td>
                <td class="px-4 py-3 text-sm text-right font-bold">${{ number_format($item->total_neto, 0, ',', '.') }}</td>
                <td class="px-4 py-3">
                    @if($item->fecha_contabilizacion)
                        <x-badge color="blue">Contabilizada</x-badge>
                    @elseif($item->verificado)
                        <x-badge color="green">Aprobada</x-badge>
                    @else
                        <x-badge color="yellow">Pendiente</x-badge>
                    @endif
                </td>
                <td class="px-4 py-3"><x-badge :color="$item->pagada ? 'green' : 'gray'">{{ $item->pagada ? 'Si' : 'No' }}</x-badge></td>
                <td class="px-4 py-3">
                    <x-action-button :href="route('nomina.liquidaciones.show', $item)" icon="view">Ver</x-action-button>
                </td>
            </tr>
        @endforeach
        <x-slot:pagination>{{ $items->links() }}</x-slot:pagination>
    </x-data-table>
@endsection
