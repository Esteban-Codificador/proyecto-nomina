<?php

namespace App\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;

class TipoActivoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Inventario\TipoActivo::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'inventario.tipos-activo';
    protected string $title = 'Tipo de Activo';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-6'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
        ];
    }
}
