@extends('layouts.app')

@section('page-title', 'Editar Nomina')

@section('content')
    <x-page-header title="Editar Nomina {{ $item->anio }}-{{ str_pad($item->mes, 2, '0', STR_PAD_LEFT) }}" />

    <div class="mx-auto max-w-2xl">
        <x-form-card :action="route('nomina.nominas-mes.update', $item)" method="PUT" title="Datos del Periodo">
            <x-input label="Fecha de Pago" name="fecha_pago" type="date" :value="$item->fecha_pago?->format('Y-m-d')" span="sm:col-span-3" />
            <x-select label="Contrato Empresa" name="contrato_empresa_id" :options="$contratos_empresa" :value="$item->contrato_empresa_id" span="sm:col-span-3" option-label="numero" />
            <x-input label="Cod. Operador" name="codigo_operador" :value="$item->codigo_operador" span="sm:col-span-2" />
            <x-input label="Cod. Periodo" name="codigo_periodo" :value="$item->codigo_periodo" span="sm:col-span-2" />
            <x-input label="No. Radicacion" name="numero_radicacion" :value="$item->numero_radicacion" span="sm:col-span-2" />
            <x-checkbox label="PILA Pagada" name="pila_pagada" :checked="$item->pila_pagada" span="sm:col-span-3" />
            <x-select label="Forma Pago Vacaciones" name="vac_forma_pago_id" :options="$formas_pago" :value="$item->vac_forma_pago_id" span="sm:col-span-3" />
        </x-form-card>
    </div>
@endsection
