@extends('layouts.app')

@section('page-title', 'Editar Sabana')

@section('content')
    @php $asociado = $sabana->contratoAsociado?->asociado; @endphp

    <x-page-header :title="'Editar Sabana: ' . ($asociado?->nombre_completo ?? '')" :description="'Periodo: ' . $sabana->fecha_inicio?->format('d/m/Y') . ' - ' . $sabana->fecha_final?->format('d/m/Y')" />

    <div class="mx-auto max-w-3xl">
        <x-form-card :action="route('nomina.sabanas.update', $sabana)" method="PUT" title="Datos Editables">
            <x-input label="Dias Trabajados" name="dias_trabajados" type="number" :value="$sabana->dias_trabajados" required span="sm:col-span-2" />
            <x-input label="Auxilio Transporte" name="auxilio_transporte" type="number" :value="$sabana->auxilio_transporte" required span="sm:col-span-2" prefix="$" />
            <x-input label="Otros Ing. Salariales" name="otros_ingresos_salariales" type="number" :value="$sabana->otros_ingresos_salariales" span="sm:col-span-2" prefix="$" />
            <x-input label="Otros Ing. No Salariales" name="otros_ingresos_no_salariales" type="number" :value="$sabana->otros_ingresos_no_salariales" span="sm:col-span-2" prefix="$" />
            <x-input label="Otras Deducciones" name="otras_deducciones" type="number" :value="$sabana->otras_deducciones" span="sm:col-span-2" prefix="$" />
            <x-input label="Dias Permiso No Rem." name="dias_permiso_no_remunerado" type="number" :value="$sabana->dias_permiso_no_remunerado" span="sm:col-span-2" />
            <x-input label="Dias Inasistencia" name="dias_inasistencia" type="number" :value="$sabana->dias_inasistencia" span="sm:col-span-2" />

            <div class="sm:col-span-6"><h4 class="text-sm font-semibold text-gray-700 border-b pb-1">Horas Extras (manual)</h4></div>
            <x-input label="HE Diurna" name="total_hora_extra_diurna" type="number" :value="$sabana->total_hora_extra_diurna" span="sm:col-span-1.5" step="0.5" />
            <x-input label="HE Nocturna" name="total_hora_extra_nocturna" type="number" :value="$sabana->total_hora_extra_nocturna" span="sm:col-span-1.5" step="0.5" />
            <x-input label="HE Diurna Fest." name="total_hora_extra_diurna_festiva" type="number" :value="$sabana->total_hora_extra_diurna_festiva" span="sm:col-span-1.5" step="0.5" />
            <x-input label="HE Noct. Fest." name="total_hora_extra_nocturna_festiva" type="number" :value="$sabana->total_hora_extra_nocturna_festiva" span="sm:col-span-1.5" step="0.5" />
        </x-form-card>
    </div>
@endsection
