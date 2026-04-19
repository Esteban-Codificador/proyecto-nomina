@extends('layouts.app')

@section('page-title', 'Amortizaciones')

@section('content')
    <x-page-header title="Amortizaciones, Prestamos y Embargos">
        <a href="{{ route('nomina.amortizaciones.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Nueva Amortizacion</a>
    </x-page-header>

    <x-search-filter placeholder="Buscar por trabajador o descripcion..." />

    <x-data-table :headers="[
        ['label' => 'Trabajador', 'key' => 'asociado'],
        ['label' => 'Tipo', 'key' => 'tipo'],
        ['label' => 'Valor Total', 'key' => 'valor_total', 'class' => 'text-right'],
        ['label' => 'Cuota', 'key' => 'valor_cuota', 'class' => 'text-right'],
        ['label' => 'Saldo', 'key' => 'saldo', 'class' => 'text-right'],
        ['label' => 'Estado', 'key' => 'pagada'],
        ['label' => '', 'key' => 'actions'],
    ]">
        @foreach($items as $item)
            <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                <td class="px-4 py-3">
                    <div class="text-sm font-medium text-gray-900">{{ $item->asociado?->nombre_completo }}</div>
                    <div class="text-xs text-gray-500">{{ $item->asociado?->documento }}</div>
                </td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->tipoAmortizacion?->nombre ?? '-' }}</td>
                <td class="px-4 py-3 text-sm text-right">${{ number_format($item->valor_total, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-sm text-right">${{ number_format($item->valor_cuota, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-sm text-right font-medium">${{ number_format($item->saldo, 0, ',', '.') }}</td>
                <td class="px-4 py-3"><x-badge :color="$item->pagada ? 'green' : ($item->saldo > 0 ? 'yellow' : 'gray')">{{ $item->pagada ? 'Pagada' : 'Activa' }}</x-badge></td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <x-action-button :href="route('nomina.amortizaciones.show', $item)" icon="view" />
                        <x-action-button :href="route('nomina.amortizaciones.edit', $item)" icon="edit" />
                    </div>
                </td>
            </tr>
        @endforeach
        <x-slot:pagination>{{ $items->links() }}</x-slot:pagination>
    </x-data-table>
@endsection
