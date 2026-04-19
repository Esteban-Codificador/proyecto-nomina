@extends('layouts.app')

@section('page-title', 'Vacaciones')

@section('content')
    <x-page-header title="Vacaciones" description="Gestion de vacaciones de trabajadores.">
        <a href="{{ route('nomina.vacaciones.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Nueva Vacacion</a>
    </x-page-header>

    <x-search-filter placeholder="Buscar por trabajador..." />

    <x-data-table :headers="[
        ['label' => 'Trabajador', 'key' => 'asociado'],
        ['label' => 'Periodo', 'key' => 'periodo'],
        ['label' => 'Dias', 'key' => 'dias_vacaciones', 'class' => 'text-right'],
        ['label' => 'Total Neto', 'key' => 'total_neto', 'class' => 'text-right'],
        ['label' => 'Estado', 'key' => 'estado'],
        ['label' => '', 'key' => 'actions'],
    ]">
        @foreach($items as $item)
            <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                <td class="px-4 py-3">
                    <div class="text-sm font-medium text-gray-900">{{ $item->asociado?->nombre_completo }}</div>
                    <div class="text-xs text-gray-500">{{ $item->asociado?->documento }}</div>
                </td>
                <td class="px-4 py-3 text-sm">{{ $item->fecha_inicio->format('d/m/Y') }} - {{ $item->fecha_final->format('d/m/Y') }}</td>
                <td class="px-4 py-3 text-sm text-right font-medium">{{ $item->dias_vacaciones }}</td>
                <td class="px-4 py-3 text-sm text-right font-bold">${{ number_format($item->total_neto, 0, ',', '.') }}</td>
                <td class="px-4 py-3">
                    @if($item->pagado) <x-badge color="green">Pagada</x-badge>
                    @elseif($item->aprobado) <x-badge color="blue">Aprobada</x-badge>
                    @else <x-badge color="yellow">Pendiente</x-badge>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <x-action-button :href="route('nomina.vacaciones.show', $item)" icon="view" />
                        <x-action-button :href="route('nomina.vacaciones.edit', $item)" icon="edit" />
                    </div>
                </td>
            </tr>
        @endforeach
        <x-slot:pagination>{{ $items->links() }}</x-slot:pagination>
    </x-data-table>
@endsection
