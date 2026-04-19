@extends('layouts.app')

@section('page-title', 'Liquidacion')

@section('content')
    <x-page-header :title="'Liquidacion: ' . $liquidacion->asociado?->nombre_completo">
        {{-- Botones de flujo según estado --}}
        @unless($liquidacion->pagada)
            @unless($liquidacion->verificado)
                <a href="{{ route('nomina.liquidaciones.edit', $liquidacion) }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Editar</a>
                <form action="{{ route('nomina.liquidaciones.aprobar', $liquidacion) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">Aprobar</button>
                </form>
            @else
                @unless($liquidacion->fecha_contabilizacion)
                    <form action="{{ route('nomina.liquidaciones.contabilizar', $liquidacion) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">Contabilizar</button>
                    </form>
                @else
                    <form action="{{ route('nomina.liquidaciones.pagar', $liquidacion) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="rounded-md bg-emerald-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500">Marcar Pagada</button>
                    </form>
                @endunless
                <form action="{{ route('nomina.liquidaciones.desaprobar', $liquidacion) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">Desaprobar</button>
                </form>
            @endunless
        @endunless
        <a href="{{ route('nomina.liquidaciones.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Volver</a>
    </x-page-header>

    {{-- Flujo de estados visual --}}
    <div class="mb-6 overflow-hidden rounded-lg bg-white shadow">
        <div class="px-6 py-4">
            <div class="flex items-center justify-between">
                @php
                    $steps = [
                        ['label' => 'Creada', 'done' => true, 'date' => $liquidacion->fecha_creacion, 'user' => $liquidacion->usuarioCreacion?->name],
                        ['label' => 'Aprobada', 'done' => $liquidacion->verificado, 'date' => $liquidacion->fecha_aprobo, 'user' => $liquidacion->usuarioAprobo?->name],
                        ['label' => 'Contabilizada', 'done' => (bool)$liquidacion->fecha_contabilizacion, 'date' => $liquidacion->fecha_contabilizacion],
                        ['label' => 'Pagada', 'done' => $liquidacion->pagada, 'date' => $liquidacion->fecha_pago_liq],
                    ];
                @endphp
                @foreach($steps as $i => $step)
                    <div class="flex flex-col items-center {{ $i < count($steps) - 1 ? 'flex-1' : '' }}">
                        <div class="flex size-8 items-center justify-center rounded-full {{ $step['done'] ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                            @if($step['done'])
                                <svg class="size-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/></svg>
                            @else
                                <span class="text-xs font-bold">{{ $i + 1 }}</span>
                            @endif
                        </div>
                        <span class="mt-1 text-xs font-medium {{ $step['done'] ? 'text-green-700' : 'text-gray-500' }}">{{ $step['label'] }}</span>
                        @if($step['date'])
                            <span class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($step['date'])->format('d/m H:i') }}</span>
                        @endif
                    </div>
                    @if($i < count($steps) - 1)
                        <div class="flex-1 border-t-2 {{ $step['done'] ? 'border-green-300' : 'border-gray-200' }} mx-2 mt-[-16px]"></div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Datos de la liquidación --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Datos de la Liquidacion</h3></div>
            <div class="px-6 py-4">
                <dl class="grid grid-cols-2 gap-4">
                    <div><dt class="text-xs text-gray-500">Trabajador</dt><dd class="text-sm font-medium">{{ $liquidacion->asociado?->nombre_completo }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Documento</dt><dd class="text-sm">{{ $liquidacion->asociado?->documento }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Tipo Contrato</dt><dd class="text-sm">{{ $liquidacion->contratoAsociado?->tipoContratoLaboral?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Fecha Liquidacion</dt><dd class="text-sm">{{ $liquidacion->fecha_liquidacion?->format('d/m/Y') }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Periodo</dt><dd class="text-sm">{{ $liquidacion->fecha_inicio->format('d/m/Y') }} - {{ $liquidacion->fecha_final->format('d/m/Y') }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Total Dias</dt><dd class="text-sm font-medium">{{ $liquidacion->total_dias }}</dd></div>
                    @if($liquidacion->concepto)
                        <div class="col-span-2"><dt class="text-xs text-gray-500">Concepto</dt><dd class="text-sm">{{ $liquidacion->concepto }}</dd></div>
                    @endif
                </dl>
            </div>
        </div>

        {{-- Resumen financiero --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Resumen Financiero</h3></div>
            <div class="px-6 py-4">
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="py-2 text-gray-600">Total Ingresos</td><td class="py-2 text-right text-green-600 font-medium">${{ number_format($liquidacion->total_ingresos, 0, ',', '.') }}</td></tr>
                        <tr><td class="py-2 text-gray-600">Total Egresos</td><td class="py-2 text-right text-red-600">${{ number_format($liquidacion->total_egresos, 0, ',', '.') }}</td></tr>
                        @if($liquidacion->indemnizacion > 0)
                        <tr><td class="py-2 text-gray-600">Indemnizacion</td><td class="py-2 text-right text-blue-600">${{ number_format($liquidacion->indemnizacion, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($liquidacion->retencion_fuente > 0)
                        <tr><td class="py-2 text-gray-600">Retencion en la Fuente</td><td class="py-2 text-right text-red-600">${{ number_format($liquidacion->retencion_fuente, 0, ',', '.') }}</td></tr>
                        @endif
                    </tbody>
                    <tfoot class="border-t-2 border-gray-300">
                        <tr><td class="py-3 text-lg font-bold">NETO A PAGAR</td><td class="py-3 text-right text-2xl font-bold text-gray-900">${{ number_format($liquidacion->total_neto, 0, ',', '.') }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- Prestaciones incluidas --}}
    @if($liquidacion->vacaciones->isNotEmpty() || $liquidacion->cesantias->isNotEmpty() || $liquidacion->primas->isNotEmpty())
    <div class="mt-6 overflow-hidden rounded-lg bg-white shadow">
        <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Prestaciones Incluidas</h3></div>
        <div class="px-6 py-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
            @if($liquidacion->vacaciones->isNotEmpty())
                <div class="rounded-md bg-blue-50 p-4">
                    <h4 class="text-sm font-semibold text-blue-800">Vacaciones</h4>
                    @foreach($liquidacion->vacaciones as $vac)
                        <p class="text-sm">{{ $vac->dias_vacaciones }} dias - ${{ number_format($vac->total_neto, 0, ',', '.') }}</p>
                    @endforeach
                </div>
            @endif
            @if($liquidacion->cesantias->isNotEmpty())
                <div class="rounded-md bg-green-50 p-4">
                    <h4 class="text-sm font-semibold text-green-800">Cesantias</h4>
                    @foreach($liquidacion->cesantias as $ces)
                        <p class="text-sm">${{ number_format($ces->total_cesantias, 0, ',', '.') }} + Int: ${{ number_format($ces->intereses, 0, ',', '.') }}</p>
                    @endforeach
                </div>
            @endif
            @if($liquidacion->primas->isNotEmpty())
                <div class="rounded-md bg-yellow-50 p-4">
                    <h4 class="text-sm font-semibold text-yellow-800">Prima</h4>
                    @foreach($liquidacion->primas as $pri)
                        <p class="text-sm">{{ $pri->dias_primas }} dias - ${{ number_format($pri->total_neto, 0, ',', '.') }}</p>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    @endif
@endsection
