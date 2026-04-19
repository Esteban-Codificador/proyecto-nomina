<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;

class OperadorPilaController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\OperadorPila::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.operadores-pila';
    protected string $title = 'Operador PILA';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'ID', 'key' => 'id', 'sortable' => true],
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'URL Login', 'key' => 'url_login', 'sortable' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-6'],
            ['label' => 'URL Login', 'name' => 'url_login', 'type' => 'url', 'required' => false, 'span' => 'sm:col-span-6'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'url_login' => ['nullable', 'url', 'max:255'],
        ];
    }
}
