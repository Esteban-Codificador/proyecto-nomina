<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;

class HoraMesController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\HoraMes::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.horas-mes';
    protected string $title = 'Horas al Mes';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'ID', 'key' => 'id', 'sortable' => true],
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Horas', 'key' => 'horas', 'sortable' => true],
            ['label' => 'Activo', 'key' => 'activo', 'sortable' => true, 'type' => 'badge'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-6'],
            ['label' => 'Horas', 'name' => 'horas', 'type' => 'number', 'required' => true, 'span' => 'sm:col-span-6'],
            ['label' => 'Activo', 'name' => 'activo', 'type' => 'checkbox', 'required' => false, 'span' => 'sm:col-span-6'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'horas' => ['required', 'numeric'],
            'activo' => ['nullable', 'boolean'],
        ];
    }
}
