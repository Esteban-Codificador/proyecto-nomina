@extends('layouts.app')

@section('page-title', $item ? 'Editar Parametro' : 'Crear Parametro')

@section('content')
    <x-page-header :title="$item ? 'Editar Parametro' : 'Crear Parametro'" />

    <div class="mx-auto max-w-2xl">
        <x-form-card
            :action="$item ? route('admin.parametros.update', $item) : route('admin.parametros.store')"
            :method="$item ? 'PUT' : 'POST'"
        >
            <x-input label="Clave" name="key" :value="$item?->key" required span="sm:col-span-3" placeholder="ej: salario_minimo" />
            <x-select label="Tipo" name="type" :value="$item?->type ?? 'string'" required span="sm:col-span-3"
                      :options="['string', 'integer', 'boolean', 'json']" />
            <x-input label="Valor" name="value" :value="$item?->value" span="sm:col-span-6" />
            <x-input label="Grupo" name="group" :value="$item?->group ?? 'general'" required span="sm:col-span-3" placeholder="ej: nomina" />
            <x-input label="Descripcion" name="description" :value="$item?->description" span="sm:col-span-3" />
        </x-form-card>
    </div>
@endsection
