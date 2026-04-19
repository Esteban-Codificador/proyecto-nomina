<?php

namespace App\Http\Controllers\Documental;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;

class DocAreaController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Documental\DocArea::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'documental.areas';
    protected string $title = 'Area Documental';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Abreviatura', 'key' => 'abreviatura'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-4'],
            ['label' => 'Abreviatura', 'name' => 'abreviatura', 'type' => 'text', 'span' => 'sm:col-span-2'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'abreviatura' => ['nullable', 'string', 'max:20'],
        ];
    }
}
