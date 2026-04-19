<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;

class JuzgadoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\Juzgado::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.juzgados';
    protected string $title = 'Juzgado';
    protected array $searchFields = ['nombre', 'codigo'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'ID', 'key' => 'id', 'sortable' => true],
            ['label' => 'Codigo', 'key' => 'codigo', 'sortable' => true],
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Codigo', 'name' => 'codigo', 'type' => 'text', 'required' => false, 'span' => 'sm:col-span-6'],
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-6'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'codigo' => ['nullable', 'string', 'max:255'],
            'nombre' => ['required', 'string', 'max:255'],
        ];
    }
}
