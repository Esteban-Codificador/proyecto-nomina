<?php

namespace App\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Inventario\TipoActivo;

class ClasificacionActivoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Inventario\ClasificacionActivo::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'inventario.clasificaciones';
    protected string $title = 'Clasificacion de Activo';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Tipo de Activo', 'key' => 'tipo_activo.nombre'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-4'],
            ['label' => 'Tipo de Activo', 'name' => 'tipo_activo_id', 'type' => 'select', 'span' => 'sm:col-span-4', 'options_key' => 'tipos_activo'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'tipos_activo' => TipoActivo::orderBy('nombre')->get(),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'tipo_activo_id' => ['nullable', 'exists:tipos_activo,id'],
        ];
    }
}
