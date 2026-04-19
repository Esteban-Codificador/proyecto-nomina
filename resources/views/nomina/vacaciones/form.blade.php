@extends('layouts.app')

@section('page-title', $item ? 'Editar Vacaciones' : 'Nuevas Vacaciones')

@section('content')
    <x-page-header :title="$item ? 'Editar Vacaciones' : 'Nuevas Vacaciones'" />

    <div class="mx-auto max-w-3xl">
        <x-form-card
            :action="$item ? route('nomina.vacaciones.update', $item) : route('nomina.vacaciones.store')"
            :method="$item ? 'PUT' : 'POST'"
            title="Datos de Vacaciones"
        >
            @unless($item)
                <x-select label="Trabajador" name="asociado_id" :options="$asociados" required span="sm:col-span-6" option-label="nombre_completo" />
            @endunless
            <x-select label="Contrato" name="contrato_asociado_id" :options="$contratos" :value="$item?->contrato_asociado_id" span="sm:col-span-3" option-label="fecha_inicio" />
            <x-input label="Fecha Inicio" name="fecha_inicio" type="date" :value="$item?->fecha_inicio?->format('Y-m-d')" required span="sm:col-span-2" />
            <x-input label="Fecha Final" name="fecha_final" type="date" :value="$item?->fecha_final?->format('Y-m-d')" required span="sm:col-span-2" />
            <x-input label="Dias Vacaciones" name="dias_vacaciones" type="number" :value="$item?->dias_vacaciones" required span="sm:col-span-2" />
            <x-select label="Forma de Pago" name="forma_pago_id" :options="$formas_pago" :value="$item?->forma_pago_id" span="sm:col-span-3" />
            <x-checkbox label="Labora Sabado" name="labora_sabado" :checked="$item?->labora_sabado" span="sm:col-span-2" />
            <x-checkbox label="Labora Domingo" name="labora_domingo" :checked="$item?->labora_domingo" span="sm:col-span-2" />
            <x-checkbox label="SS en Nomina" name="seguridad_en_nomina" :checked="$item?->seguridad_en_nomina" span="sm:col-span-2" />
        </x-form-card>
    </div>
@endsection
