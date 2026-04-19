@extends('layouts.app')

@section('page-title', $item ? 'Editar Contrato' : 'Nuevo Contrato')

@section('content')
    <x-page-header :title="$item ? 'Editar Contrato' : 'Nuevo Contrato'" />

    <div class="mx-auto max-w-3xl">
        <x-form-card
            :action="$item ? route('clientes.contratos-asociado.update', $item) : route('clientes.contratos-asociado.store')"
            :method="$item ? 'PUT' : 'POST'"
            title="Datos del Contrato"
        >
            @unless($item)
                <x-select label="Trabajador" name="asociado_id" :options="$asociados" :value="old('asociado_id', $preselected_asociado ?? null)" required span="sm:col-span-6"
                          option-label="nombre_completo" />
            @endunless
            <x-select label="Contrato Empresa" name="contrato_empresa_id" :options="$contratos_empresa" :value="$item?->contrato_empresa_id" span="sm:col-span-3" option-label="numero" />
            <x-select label="Tipo Contrato" name="tipo_contrato_laboral_id" :options="$tipos_contrato" :value="$item?->tipo_contrato_laboral_id" span="sm:col-span-3" />
            <x-input label="Fecha Inicio" name="fecha_inicio" type="date" :value="$item?->fecha_inicio?->format('Y-m-d')" required span="sm:col-span-2" />
            <x-input label="Fecha Final" name="fecha_final" type="date" :value="$item?->fecha_final?->format('Y-m-d')" span="sm:col-span-2" />
            <x-checkbox label="Indefinido" name="indefinido" :checked="$item?->indefinido" span="sm:col-span-2" />
            <x-input label="Sueldo Base" name="sueldo_base" type="number" :value="$item?->sueldo_base" required span="sm:col-span-2" prefix="$" />
            <x-input label="Compensacion Basica" name="compensacion_basica" type="number" :value="$item?->compensacion_basica" span="sm:col-span-2" prefix="$" />
            <x-checkbox label="Salario Integral" name="salario_integral" :checked="$item?->salario_integral" span="sm:col-span-2" />
            <x-select label="Estado" name="estado" :value="$item?->estado ?? 'activo'" :options="['activo','inactivo','liquidado']" required span="sm:col-span-2" />
            <x-checkbox label="Pago Aux. Transporte" name="pago_aux_transporte" :checked="$item?->pago_aux_transporte ?? true" span="sm:col-span-2" />
            <x-select label="Tipo Labor" name="tipo_labor_id" :options="$tipos_labor" :value="$item?->tipo_labor_id" span="sm:col-span-3" />
            <x-select label="Tipo Vinculacion" name="tipo_vinculacion_id" :options="$tipos_vinculacion" :value="$item?->tipo_vinculacion_id" span="sm:col-span-3" />
            <x-select label="Nivel Riesgo" name="nivel_riesgo_id" :options="$niveles_riesgo" :value="$item?->nivel_riesgo_id" span="sm:col-span-3" option-label="nivel" />
            <x-input label="Centro Costos" name="centro_costos" :value="$item?->centro_costos" span="sm:col-span-3" />
        </x-form-card>
    </div>
@endsection
