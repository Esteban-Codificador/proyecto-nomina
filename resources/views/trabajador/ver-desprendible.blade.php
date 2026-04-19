@extends('layouts.trabajador')

@section('page-title', 'Detalle Desprendible')

@section('content')
    <div class="mb-4">
        <a href="{{ route('trabajador.desprendibles') }}" class="text-sm text-teal-600 hover:text-teal-500">&larr; Volver a desprendibles</a>
    </div>

    <div class="overflow-hidden rounded-lg bg-white shadow">
        <div class="border-b border-gray-200 px-6 py-4">
            <h3 class="text-base font-semibold">Período: {{ $sabana->fecha_inicio?->format('d/m/Y') }} - {{ $sabana->fecha_final?->format('d/m/Y') }}</h3>
        </div>

        <div class="px-6 py-4">
            {{-- Ingresos --}}
            <h4 class="mb-2 text-sm font-semibold text-green-700">Ingresos</h4>
            <dl class="mb-4 grid grid-cols-2 gap-2 sm:grid-cols-3">
                <div><dt class="text-xs text-gray-500">Sueldo Base</dt><dd class="text-sm">${{ number_format($sabana->sueldo_base, 0, ',', '.') }}</dd></div>
                @if($sabana->compensacion_basica > 0)
                <div><dt class="text-xs text-gray-500">Compensación Básica</dt><dd class="text-sm">${{ number_format($sabana->compensacion_basica, 0, ',', '.') }}</dd></div>
                @endif
                @if($sabana->auxilio_transporte > 0)
                <div><dt class="text-xs text-gray-500">Auxilio Transporte</dt><dd class="text-sm">${{ number_format($sabana->auxilio_transporte, 0, ',', '.') }}</dd></div>
                @endif
                @if($sabana->precio_hora_extra_diurna > 0)
                <div><dt class="text-xs text-gray-500">H. Extra Diurna ({{ $sabana->total_hora_extra_diurna }}h)</dt><dd class="text-sm">${{ number_format($sabana->precio_hora_extra_diurna, 0, ',', '.') }}</dd></div>
                @endif
                @if($sabana->precio_hora_extra_nocturna > 0)
                <div><dt class="text-xs text-gray-500">H. Extra Nocturna ({{ $sabana->total_hora_extra_nocturna }}h)</dt><dd class="text-sm">${{ number_format($sabana->precio_hora_extra_nocturna, 0, ',', '.') }}</dd></div>
                @endif
                @if($sabana->otros_ingresos_salariales > 0)
                <div><dt class="text-xs text-gray-500">Otros Ingresos Salariales</dt><dd class="text-sm">${{ number_format($sabana->otros_ingresos_salariales, 0, ',', '.') }}</dd></div>
                @endif
                @if($sabana->otros_ingresos_no_salariales > 0)
                <div><dt class="text-xs text-gray-500">Otros Ingresos No Salariales</dt><dd class="text-sm">${{ number_format($sabana->otros_ingresos_no_salariales, 0, ',', '.') }}</dd></div>
                @endif
            </dl>

            {{-- Deducciones --}}
            <h4 class="mb-2 text-sm font-semibold text-red-700">Deducciones</h4>
            <dl class="mb-4 grid grid-cols-2 gap-2 sm:grid-cols-3">
                @if($sabana->salud_empleado > 0)
                <div><dt class="text-xs text-gray-500">Salud</dt><dd class="text-sm">${{ number_format($sabana->salud_empleado, 0, ',', '.') }}</dd></div>
                @endif
                @if($sabana->pension_empleado > 0)
                <div><dt class="text-xs text-gray-500">Pensión</dt><dd class="text-sm">${{ number_format($sabana->pension_empleado, 0, ',', '.') }}</dd></div>
                @endif
                @if($sabana->rete_fuente > 0)
                <div><dt class="text-xs text-gray-500">Retención en la Fuente</dt><dd class="text-sm">${{ number_format($sabana->rete_fuente, 0, ',', '.') }}</dd></div>
                @endif
                @if($sabana->otras_deducciones > 0)
                <div><dt class="text-xs text-gray-500">Otras Deducciones</dt><dd class="text-sm">${{ number_format($sabana->otras_deducciones, 0, ',', '.') }}</dd></div>
                @endif
            </dl>

            {{-- Totales --}}
            <div class="border-t border-gray-200 pt-4">
                <dl class="grid grid-cols-3 gap-4">
                    <div><dt class="text-xs text-gray-500">Total Ingresos</dt><dd class="text-lg font-semibold text-green-600">${{ number_format($sabana->total_ingresos, 0, ',', '.') }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Total Deducciones</dt><dd class="text-lg font-semibold text-red-600">${{ number_format($sabana->total_deducciones, 0, ',', '.') }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Neto a Pagar</dt><dd class="text-xl font-bold text-gray-900">${{ number_format($sabana->total_neto, 0, ',', '.') }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
@endsection
