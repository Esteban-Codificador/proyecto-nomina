@extends('layouts.app')

@section('page-title', 'Nueva Nomina')

@section('content')
    <x-page-header title="Crear Nomina Mensual" />

    <div class="mx-auto max-w-2xl">
        <x-form-card action="{{ route('nomina.nominas-mes.store') }}" title="Datos del Periodo">
            <x-input label="Ano" name="anio" type="number" :value="now()->year" required span="sm:col-span-2" />
            <x-select label="Mes" name="mes" :value="now()->month" required span="sm:col-span-2"
                :options="collect(range(1,12))->map(fn($m) => (object)['id' => $m, 'nombre' => DateTime::createFromFormat('!m', $m)->format('F')])" />
            <x-input label="Fecha de Pago" name="fecha_pago" type="date" span="sm:col-span-2" />
            <x-input label="Cod. Operador" name="codigo_operador" span="sm:col-span-3" />
            <x-input label="Cod. Periodo" name="codigo_periodo" span="sm:col-span-3" />
        </x-form-card>
    </div>
@endsection
