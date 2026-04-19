<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;

class DepartamentoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\Departamento::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.departamentos';
    protected string $title = 'Departamento';
    protected array $searchFields = ['nombre', 'codigo_pila'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Codigo PILA', 'key' => 'codigo_pila', 'sortable' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-4'],
            ['label' => 'Codigo PILA', 'name' => 'codigo_pila', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Codigo FTech', 'name' => 'codigo_ftech', 'type' => 'text', 'span' => 'sm:col-span-2'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'codigo_pila' => ['nullable', 'string', 'max:10'],
            'codigo_ftech' => ['nullable', 'string', 'max:20'],
        ];
    }
}
