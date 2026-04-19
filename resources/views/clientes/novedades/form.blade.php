@extends('layouts.app')

@section('page-title', $item ? 'Editar Novedad' : 'Nueva Novedad')

@section('content')
    <x-page-header :title="$item ? 'Editar Novedad' : 'Nueva Novedad'" />

    <div class="mx-auto max-w-3xl">
        <x-form-card
            :action="$item ? route('clientes.novedades.update', $item) : route('clientes.novedades.store')"
            :method="$item ? 'PUT' : 'POST'"
            title="Datos de la Novedad"
        >
            <x-select label="Trabajador" name="asociado_id" :options="$asociados" :value="$item?->asociado_id" required span="sm:col-span-6" option-label="nombre_completo" />
            <x-select label="Tipo Novedad" name="tipo_novedad_id" :options="$tipos_novedad" :value="$item?->tipo_novedad_id" required span="sm:col-span-3" />
            <x-select label="Estado" name="estado" :value="$item?->estado ?? 'pendiente'" :options="['pendiente','aprobada','rechazada']" required span="sm:col-span-3" />
            <x-input label="Fecha Inicio" name="fecha_inicio" type="date" :value="$item?->fecha_inicio?->format('Y-m-d')" required span="sm:col-span-2" />
            <x-input label="Fecha Fin" name="fecha_fin" type="date" :value="$item?->fecha_fin?->format('Y-m-d')" span="sm:col-span-2" />
            <x-input label="Total Dias" name="total_dias" type="number" :value="$item?->total_dias" span="sm:col-span-2" />
            <x-select label="Contrato" name="contrato_asociado_id" :options="$contratos" :value="$item?->contrato_asociado_id" span="sm:col-span-3"
                      option-label="fecha_inicio" />
            <x-select label="Motivo Retiro" name="motivo_retiro_id" :options="$motivos_retiro" :value="$item?->motivo_retiro_id" span="sm:col-span-3" />
            <x-input label="Cod. Diagnostico" name="diagnostico_codigo" :value="$item?->diagnostico_codigo" span="sm:col-span-2" />
            <x-textarea label="Descripcion" name="descripcion" :value="$item?->descripcion" span="sm:col-span-6" />
            <x-textarea label="Observaciones" name="observaciones" :value="$item?->observaciones" span="sm:col-span-6" />
            @if($item)
                <x-checkbox label="Verificado" name="verificado" :checked="$item->verificado" span="sm:col-span-3" />
            @endif
        </x-form-card>
    </div>
@endsection
