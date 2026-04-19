@extends('layouts.app')

@section('page-title', 'Sabana de Nomina')

@section('content')
    <x-page-header title="Sabana Submensual" description="Detalle de nomina por trabajador y periodo." />

    <x-search-filter placeholder="Buscar por trabajador...">
        <select name="sub_nomina_id" class="rounded-md border-0 py-2 text-sm text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600">
            <option value="">Todos los periodos</option>
            @foreach($subNominas as $sn)
                <option value="{{ $sn->id }}" {{ request('sub_nomina_id') == $sn->id ? 'selected' : '' }}>
                    {{ $sn->fecha_inicial->format('d/m') }} - {{ $sn->fecha_final->format('d/m/Y') }}
                </option>
            @endforeach
        </select>
    </x-search-filter>

    <x-data-table :headers="[
        ['label' => 'Trabajador', 'key' => 'trabajador'],
        ['label' => 'Periodo', 'key' => 'periodo'],
        ['label' => 'Dias', 'key' => 'dias_trabajados', 'class' => 'text-right'],
        ['label' => 'Ingresos', 'key' => 'total_ingresos', 'class' => 'text-right'],
        ['label' => 'Deducciones', 'key' => 'total_deducciones', 'class' => 'text-right'],
        ['label' => 'Neto', 'key' => 'total_neto', 'class' => 'text-right'],
        ['label' => 'Estado', 'key' => 'verificado'],
        ['label' => '', 'key' => 'actions'],
    ]">
        @foreach($items as $item)
            <tr class="{{ $loop->even ? 'bg-gray-50' : '' }}">
                <td class="px-4 py-3">
                    <div class="text-sm font-medium text-gray-900">{{ $item->contratoAsociado?->asociado?->apellidos }} {{ $item->contratoAsociado?->asociado?->nombres }}</div>
                    <div class="text-xs text-gray-500">{{ $item->contratoAsociado?->asociado?->documento }}</div>
                </td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->fecha_inicio?->format('d/m') }} - {{ $item->fecha_final?->format('d/m') }}</td>
                <td class="px-4 py-3 text-sm text-right">{{ $item->dias_trabajados }}</td>
                <td class="px-4 py-3 text-sm text-right text-green-600">${{ number_format($item->total_ingresos, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-sm text-right text-red-600">${{ number_format($item->total_deducciones, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-sm text-right font-bold">${{ number_format($item->total_neto, 0, ',', '.') }}</td>
                <td class="px-4 py-3"><x-badge :color="$item->verificado ? 'green' : 'gray'">{{ $item->verificado ? 'OK' : 'Pend.' }}</x-badge></td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <x-action-button :href="route('nomina.sabanas.show', $item)" icon="view" />
                        @unless($item->verificado)
                            <x-action-button :href="route('nomina.sabanas.edit', $item)" icon="edit" />
                        @endunless
                    </div>
                </td>
            </tr>
        @endforeach
        <x-slot:pagination>{{ $items->links() }}</x-slot:pagination>
    </x-data-table>
@endsection
