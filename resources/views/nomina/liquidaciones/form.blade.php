@extends('layouts.app')

@section('page-title', $item ? 'Editar Liquidacion' : 'Nueva Liquidacion')

@section('content')
    <x-page-header :title="$item ? 'Editar Liquidacion' : 'Nueva Liquidacion'" />

    <div class="mx-auto max-w-3xl">
        <x-form-card
            :action="$item ? route('nomina.liquidaciones.update', $item) : route('nomina.liquidaciones.store')"
            :method="$item ? 'PUT' : 'POST'"
            title="Datos de la Liquidacion"
        >
            @unless($item)
                <x-select label="Trabajador" name="asociado_id" :options="$asociados" required span="sm:col-span-6" option-label="nombre_completo" />
                <x-select label="Contrato" name="contrato_asociado_id" :options="$contratos" required span="sm:col-span-6"
                          option-label="fecha_inicio" />
            @endunless
            <x-input label="Fecha Inicio" name="fecha_inicio" type="date" :value="$item?->fecha_inicio?->format('Y-m-d')" required span="sm:col-span-2" />
            <x-input label="Fecha Final" name="fecha_final" type="date" :value="$item?->fecha_final?->format('Y-m-d')" required span="sm:col-span-2" />
            <x-input label="Fecha Liquidacion" name="fecha_liquidacion" type="date" :value="$item?->fecha_liquidacion?->format('Y-m-d') ?? now()->format('Y-m-d')" required span="sm:col-span-2" />
            @if($item)
                <x-input label="Indemnizacion" name="indemnizacion" type="number" :value="$item->indemnizacion" span="sm:col-span-3" prefix="$" />
            @endif
            <x-select label="Forma de Pago" name="forma_pago_id" :options="$formas_pago" :value="$item?->forma_pago_id" span="sm:col-span-3" />
            <x-textarea label="Concepto / Motivo" name="concepto" :value="$item?->concepto" span="sm:col-span-6" />
        </x-form-card>
    </div>
@endsection
