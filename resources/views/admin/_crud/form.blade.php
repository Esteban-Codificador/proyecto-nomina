@extends('layouts.app')

@section('page-title', $title)

@section('content')
    <x-page-header :title="$title" />

    <div class="mx-auto max-w-3xl">
        <x-form-card
            :action="$item ? route($routePrefix . '.update', $item->id) : route($routePrefix . '.store')"
            :method="$item ? 'PUT' : 'POST'"
        >
            @foreach($fields as $field)
                @switch($field['type'] ?? 'text')
                    @case('select')
                        <x-select
                            :label="$field['label']"
                            :name="$field['name']"
                            :options="$extras[$field['options_key']] ?? []"
                            :value="old($field['name'], $item?->{$field['name']})"
                            :required="$field['required'] ?? false"
                            :span="$field['span'] ?? 'sm:col-span-3'"
                            :option-value="$field['optionValue'] ?? 'id'"
                            :option-label="$field['optionLabel'] ?? 'nombre'"
                        />
                        @break
                    @case('location')
                        <x-location-select
                            :departamento-name="$field['departamento_name']"
                            :ciudad-name="$field['ciudad_name']"
                            :departamento-label="$field['departamento_label'] ?? 'Departamento'"
                            :ciudad-label="$field['ciudad_label'] ?? 'Ciudad'"
                            :departamento-value="old($field['departamento_name'], $item?->{$field['departamento_name']})"
                            :ciudad-value="old($field['ciudad_name'], $item?->{$field['ciudad_name']})"
                            :departamentos="$extras[$field['options_key']] ?? []"
                            :span-departamento="$field['span'] ?? 'sm:col-span-3'"
                            :span-ciudad="$field['span'] ?? 'sm:col-span-3'"
                        />
                        @break
                    @case('checkbox')
                        <x-checkbox
                            :label="$field['label']"
                            :name="$field['name']"
                            :checked="old($field['name'], $item?->{$field['name']})"
                            :span="$field['span'] ?? 'sm:col-span-3'"
                        />
                        @break
                    @case('textarea')
                        <x-textarea
                            :label="$field['label']"
                            :name="$field['name']"
                            :value="old($field['name'], $item?->{$field['name']})"
                            :required="$field['required'] ?? false"
                            :span="$field['span'] ?? 'sm:col-span-6'"
                        />
                        @break
                    @default
                        <x-input
                            :label="$field['label']"
                            :name="$field['name']"
                            :type="$field['type'] ?? 'text'"
                            :value="old($field['name'], $item?->{$field['name']})"
                            :required="$field['required'] ?? false"
                            :span="$field['span'] ?? 'sm:col-span-3'"
                            :placeholder="$field['placeholder'] ?? ''"
                        />
                @endswitch
            @endforeach
        </x-form-card>
    </div>
@endsection
