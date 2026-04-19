<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;

class TipoEmpresaController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\TipoEmpresa::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.tipos-empresa';
    protected string $title = 'Empresa / Asociacion';
    protected array $searchFields = ['nombre', 'nit', 'razon_social'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Sigla', 'key' => 'sigla', 'sortable' => true],
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'NIT', 'key' => 'nit'],
            ['label' => 'Razon Social', 'key' => 'razon_social'],
            ['label' => 'Activa', 'key' => 'activo', 'badge' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-4'],
            ['label' => 'Sigla', 'name' => 'sigla', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'NIT', 'name' => 'nit', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Dig. Verificacion', 'name' => 'digito_verificacion', 'type' => 'text', 'span' => 'sm:col-span-1'],
            ['label' => 'Razon Social', 'name' => 'razon_social', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Representante Legal', 'name' => 'representante_legal', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Direccion', 'name' => 'direccion', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Telefono', 'name' => 'telefono', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Programa Contable', 'name' => 'programa_contable', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Activa', 'name' => 'activo', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'sigla' => ['nullable', 'string', 'max:20'],
            'nit' => ['nullable', 'string', 'max:20'],
            'digito_verificacion' => ['nullable', 'string', 'max:5'],
            'razon_social' => ['nullable', 'string', 'max:255'],
            'representante_legal' => ['nullable', 'string', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:250'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'programa_contable' => ['nullable', 'string', 'max:100'],
            'activo' => ['boolean'],
        ];
    }
}
