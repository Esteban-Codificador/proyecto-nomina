<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;

class OficioController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Clientes\Oficio::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'clientes.oficios';
    protected string $title = 'Oficio';
    protected array $searchFields = ['nombre', 'codigo_pila'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Codigo PILA', 'key' => 'codigo_pila'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Codigo PILA', 'name' => 'codigo_pila', 'type' => 'text', 'span' => 'sm:col-span-3'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'codigo_pila' => ['nullable', 'string', 'max:20'],
        ];
    }
}
