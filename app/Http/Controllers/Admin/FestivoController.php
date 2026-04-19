<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;

class FestivoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\Festivo::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.festivos';
    protected string $title = 'Festivo';
    protected array $searchFields = ['descripcion'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Fecha', 'key' => 'fecha', 'sortable' => true],
            ['label' => 'Descripcion', 'key' => 'descripcion', 'sortable' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Fecha', 'name' => 'fecha', 'type' => 'date', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Descripcion', 'name' => 'descripcion', 'type' => 'text', 'span' => 'sm:col-span-3'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'fecha' => ['required', 'date', "unique:festivos,fecha,{$id}"],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ];
    }
}
