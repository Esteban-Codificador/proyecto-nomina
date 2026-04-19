@extends('layouts.app')

@section('page-title', 'Crear Sub-periodo')

@section('content')
    <x-page-header title="Crear Sub-periodo" :description="$nominaMes ? 'Para nomina ' . $nominaMes->anio . '-' . str_pad($nominaMes->mes, 2, '0', STR_PAD_LEFT) : ''" />

    <div class="mx-auto max-w-2xl">
        <x-form-card action="{{ route('nomina.sub-nominas.store') }}" title="Datos del Sub-periodo">
            @if($nominaMes)
                <input type="hidden" name="nomina_mes_id" value="{{ $nominaMes->id }}">
            @else
                <x-input label="ID Nomina Mes" name="nomina_mes_id" required span="sm:col-span-6" hint="ID de la nomina mensual padre" />
            @endif

            <x-input label="Fecha Inicial" name="fecha_inicial" type="date" :value="$fechaSugerida" required span="sm:col-span-3" />
            <x-input label="Fecha Final" name="fecha_final" type="date" :value="$fechaFinSugerida" required span="sm:col-span-3" />
            <x-input label="Fecha Inicio Recargos" name="fecha_inicial_recargo" type="date" :value="$fechaSugerida" span="sm:col-span-3" hint="Por defecto igual a fecha inicial" />
            <x-input label="Fecha Final Recargos" name="fecha_final_recargo" type="date" :value="$fechaFinSugerida" span="sm:col-span-3" hint="Por defecto igual a fecha final" />
            <x-input label="Dias de Nomina" name="dias_nomina" type="number" span="sm:col-span-2" hint="Se calcula automaticamente si se deja vacio" />
            <x-input label="Limite Horas Extra" name="limite_horas_extra" type="number" value="0" span="sm:col-span-2" />
            <x-select label="Forma de Pago" name="forma_pago_id" :options="$formas_pago" span="sm:col-span-2" />
            <x-input label="Fecha de Pago" name="fecha_pago" type="date" span="sm:col-span-3" />
            <x-checkbox label="Sub-periodo adicional / extraordinario" name="adicional" span="sm:col-span-3" />

            <div class="sm:col-span-6"><p class="border-t border-[#E5E7EB] pt-3 text-[12px] font-semibold text-gray-500">Contabilidad (opcional)</p></div>
            <x-input label="Tipo Comprobante" name="tipo_comprobante" span="sm:col-span-2" />
            <x-input label="Cod. Comprobante" name="codigo_comprobante" span="sm:col-span-2" />
            <x-input label="No. Documento" name="numero_documento" span="sm:col-span-2" />
            <x-select label="Periodo Cesantias" name="periodo_cesantias_id" :options="$periodos_cesantias" span="sm:col-span-3" option-label="nombre" />
        </x-form-card>
    </div>
@endsection
