<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;

class RiesgoProfesionalController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\RiesgoProfesional::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.riesgos-profesionales';
    protected string $title = 'Riesgo Profesional';
    protected array $searchFields = ['nivel'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'ID', 'key' => 'id', 'sortable' => true],
            ['label' => 'Nivel', 'key' => 'nivel', 'sortable' => true],
            ['label' => 'Porcentaje', 'key' => 'porcentaje', 'sortable' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nivel', 'name' => 'nivel', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-6'],
            ['label' => 'Porcentaje', 'name' => 'porcentaje', 'type' => 'number', 'required' => true, 'step' => '0.0001', 'span' => 'sm:col-span-6'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nivel' => ['required', 'string', 'max:255'],
            'porcentaje' => ['required', 'numeric'],
        ];
    }
}
