@extends('layouts.app')

@section('page-title', 'Detalle Sabana')

@section('content')
    @php $asociado = $sabana->contratoAsociado?->asociado; @endphp

    <x-page-header :title="$asociado?->nombre_completo ?? 'Sabana'" :description="'Periodo: ' . $sabana->fecha_inicio?->format('d/m/Y') . ' - ' . $sabana->fecha_final?->format('d/m/Y')">
        <a href="{{ route('nomina.sabanas.tirilla-pdf', $sabana) }}" class="rounded-[6px] border border-red-300 bg-red-50 px-3 py-[7px] text-[13px] font-medium text-red-700 hover:bg-red-100">Tirilla PDF</a>
        <form action="{{ route('nomina.sabanas.verificar', $sabana) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="rounded-[6px] {{ $sabana->verificado ? 'bg-amber-500 hover:bg-amber-400' : 'bg-[#0E55B9] hover:bg-[#0A3F8A]' }} px-3 py-[7px] text-[13px] font-medium text-white">
                {{ $sabana->verificado ? 'Desverificar' : 'Verificar' }}
            </button>
        </form>
        @unless($sabana->verificado)
            <a href="{{ route('nomina.sabanas.edit', $sabana) }}" class="rounded-[6px] border border-[#E5E7EB] bg-white px-3 py-[7px] text-[13px] font-medium text-gray-700 hover:bg-gray-50">Editar</a>
        @endunless
        <a href="{{ route('nomina.sabanas.index', ['sub_nomina_id' => $sabana->sub_nomina_id]) }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Volver</a>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- INGRESOS --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 bg-green-50 px-6 py-3"><h3 class="text-sm font-semibold text-green-800">Ingresos</h3></div>
            <div class="px-6 py-4">
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="py-1.5 text-gray-600">Sueldo Base</td><td class="py-1.5 text-right font-medium">${{ number_format($sabana->sueldo_base, 0, ',', '.') }}</td></tr>
                        @if($sabana->compensacion_basica > 0)
                        <tr><td class="py-1.5 text-gray-600">Compensacion Basica</td><td class="py-1.5 text-right">${{ number_format($sabana->compensacion_basica, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->auxilio_transporte > 0)
                        <tr><td class="py-1.5 text-gray-600">Auxilio Transporte</td><td class="py-1.5 text-right">${{ number_format($sabana->auxilio_transporte, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->precio_hora_extra_diurna > 0)
                        <tr><td class="py-1.5 text-gray-600">H. Extra Diurna ({{ $sabana->total_hora_extra_diurna }}h)</td><td class="py-1.5 text-right">${{ number_format($sabana->precio_hora_extra_diurna, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->precio_hora_extra_nocturna > 0)
                        <tr><td class="py-1.5 text-gray-600">H. Extra Nocturna ({{ $sabana->total_hora_extra_nocturna }}h)</td><td class="py-1.5 text-right">${{ number_format($sabana->precio_hora_extra_nocturna, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->precio_hora_extra_diurna_festiva > 0)
                        <tr><td class="py-1.5 text-gray-600">H. Extra Diurna Fest. ({{ $sabana->total_hora_extra_diurna_festiva }}h)</td><td class="py-1.5 text-right">${{ number_format($sabana->precio_hora_extra_diurna_festiva, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->precio_hora_extra_nocturna_festiva > 0)
                        <tr><td class="py-1.5 text-gray-600">H. Extra Noct. Fest. ({{ $sabana->total_hora_extra_nocturna_festiva }}h)</td><td class="py-1.5 text-right">${{ number_format($sabana->precio_hora_extra_nocturna_festiva, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->precio_hora_recargo_nocturno > 0)
                        <tr><td class="py-1.5 text-gray-600">Recargo Nocturno ({{ $sabana->total_hora_recargo_nocturno }}h)</td><td class="py-1.5 text-right">${{ number_format($sabana->precio_hora_recargo_nocturno, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->otros_ingresos_salariales > 0)
                        <tr><td class="py-1.5 text-gray-600">Otros Ingresos Salariales</td><td class="py-1.5 text-right">${{ number_format($sabana->otros_ingresos_salariales, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->otros_ingresos_no_salariales > 0)
                        <tr><td class="py-1.5 text-gray-600">Otros Ingresos No Salariales</td><td class="py-1.5 text-right">${{ number_format($sabana->otros_ingresos_no_salariales, 0, ',', '.') }}</td></tr>
                        @endif
                        {{-- Otros ingresos vinculados --}}
                        @foreach($otrosIngresos as $oi)
                        <tr><td class="py-1.5 text-gray-600">{{ $oi->tipoIngreso?->nombre ?? $oi->descripcion ?? 'Otro Ingreso' }}</td><td class="py-1.5 text-right">${{ number_format($oi->valor, 0, ',', '.') }}</td></tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2 border-green-200">
                        <tr><td class="py-2 font-bold text-green-800">TOTAL INGRESOS</td><td class="py-2 text-right text-lg font-bold text-green-700">${{ number_format($sabana->total_ingresos, 0, ',', '.') }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- DEDUCCIONES --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 bg-red-50 px-6 py-3"><h3 class="text-sm font-semibold text-red-800">Deducciones</h3></div>
            <div class="px-6 py-4">
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-gray-100">
                        @if($sabana->salud_empleado > 0)
                        <tr><td class="py-1.5 text-gray-600">Salud Empleado</td><td class="py-1.5 text-right">${{ number_format($sabana->salud_empleado, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->pension_empleado > 0)
                        <tr><td class="py-1.5 text-gray-600">Pension Empleado</td><td class="py-1.5 text-right">${{ number_format($sabana->pension_empleado, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->fsp_solidaridad > 0 || $sabana->fsp_subsistencia > 0)
                        <tr><td class="py-1.5 text-gray-600">Fondo Solidaridad</td><td class="py-1.5 text-right">${{ number_format($sabana->fsp_solidaridad + $sabana->fsp_subsistencia, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->rete_fuente > 0)
                        <tr><td class="py-1.5 text-gray-600">Retencion en la Fuente</td><td class="py-1.5 text-right">${{ number_format($sabana->rete_fuente, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->aporte_voluntario_pension > 0)
                        <tr><td class="py-1.5 text-gray-600">Aporte Vol. Pension</td><td class="py-1.5 text-right">${{ number_format($sabana->aporte_voluntario_pension, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->deduccion_inasistencia > 0)
                        <tr><td class="py-1.5 text-gray-600">Deduccion Inasistencia</td><td class="py-1.5 text-right">${{ number_format($sabana->deduccion_inasistencia, 0, ',', '.') }}</td></tr>
                        @endif
                        @if($sabana->otras_deducciones > 0)
                        <tr><td class="py-1.5 text-gray-600">Otras Deducciones</td><td class="py-1.5 text-right">${{ number_format($sabana->otras_deducciones, 0, ',', '.') }}</td></tr>
                        @endif
                        {{-- Otros egresos vinculados --}}
                        @foreach($otrosEgresos as $oe)
                        <tr><td class="py-1.5 text-gray-600">{{ $oe->tipoEgreso?->nombre ?? $oe->descripcion ?? 'Otro Egreso' }}</td><td class="py-1.5 text-right">${{ number_format($oe->valor, 0, ',', '.') }}</td></tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2 border-red-200">
                        <tr><td class="py-2 font-bold text-red-800">TOTAL DEDUCCIONES</td><td class="py-2 text-right text-lg font-bold text-red-700">${{ number_format($sabana->total_deducciones, 0, ',', '.') }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- NETO + INFO ADICIONAL --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="overflow-hidden rounded-lg bg-indigo-600 px-6 py-5 shadow text-center text-white">
            <p class="text-sm font-medium text-indigo-200">Neto a Pagar</p>
            <p class="mt-1 text-3xl font-bold">${{ number_format($sabana->total_neto, 0, ',', '.') }}</p>
        </div>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-3"><h3 class="text-sm font-semibold text-gray-900">Datos del Periodo</h3></div>
            <div class="px-6 py-4 grid grid-cols-2 gap-2 text-sm">
                <div><span class="text-xs text-gray-500">Dias Trabajados</span><br><strong>{{ $sabana->dias_trabajados }}</strong></div>
                <div><span class="text-xs text-gray-500">Dias Laborales</span><br><strong>{{ $sabana->dias_laborales }}</strong></div>
                <div><span class="text-xs text-gray-500">Salario Cotizar</span><br><strong>${{ number_format($sabana->salario_cotizar, 0, ',', '.') }}</strong></div>
                <div><span class="text-xs text-gray-500">Integral</span><br><x-badge :color="$sabana->salario_integral ? 'green' : 'gray'">{{ $sabana->salario_integral ? 'Si' : 'No' }}</x-badge></div>
            </div>
        </div>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-3"><h3 class="text-sm font-semibold text-gray-900">Aportes Empresa</h3></div>
            <div class="px-6 py-4 grid grid-cols-2 gap-2 text-sm">
                <div><span class="text-xs text-gray-500">Salud Empresa</span><br>${{ number_format($sabana->salud_empresa, 0, ',', '.') }}</div>
                <div><span class="text-xs text-gray-500">Pension Empresa</span><br>${{ number_format($sabana->pension_empresa, 0, ',', '.') }}</div>
                <div><span class="text-xs text-gray-500">ARL</span><br>${{ number_format($sabana->riesgos, 0, ',', '.') }}</div>
                <div><span class="text-xs text-gray-500">Provisiones</span><br>${{ number_format($sabana->apro_prima + $sabana->apro_vacaciones + $sabana->apro_cesantias, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
@endsection
