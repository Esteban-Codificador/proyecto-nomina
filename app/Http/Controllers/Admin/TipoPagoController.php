<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;

class TipoPagoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\TipoPago::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.tipos-pago';
    protected string $title = 'Tipo de Pago';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'ID', 'key' => 'id', 'sortable' => true],
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Descripcion', 'key' => 'descripcion', 'sortable' => true],
            ['label' => 'Activo', 'key' => 'activo', 'sortable' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-6'],
            ['label' => 'Descripcion', 'name' => 'descripcion', 'type' => 'textarea', 'required' => false, 'span' => 'sm:col-span-6'],
            ['label' => 'Activo', 'name' => 'activo', 'type' => 'checkbox', 'required' => false, 'span' => 'sm:col-span-6'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'activo' => ['nullable', 'boolean'],
        ];
    }
}
