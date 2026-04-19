<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;

class InstitucionEducativaController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\InstitucionEducativa::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.instituciones-educativas';
    protected string $title = 'Institucion Educativa';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'ID', 'key' => 'id', 'sortable' => true],
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Tipo Entidad', 'key' => 'tipo_entidad', 'sortable' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-6'],
            ['label' => 'Tipo Entidad', 'name' => 'tipo_entidad', 'type' => 'text', 'required' => false, 'span' => 'sm:col-span-6'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'tipo_entidad' => ['nullable', 'string', 'max:255'],
        ];
    }
}
