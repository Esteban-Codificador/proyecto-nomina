<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Admin\Puc;

class AfpController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\Afp::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.afps';
    protected string $title = 'AFP';
    protected array $searchFields = ['nombre', 'nit', 'codigo_pila'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Codigo PILA', 'key' => 'codigo_pila', 'sortable' => true],
            ['label' => 'NIT', 'key' => 'nit'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-4'],
            ['label' => 'Codigo PILA', 'name' => 'codigo_pila', 'type' => 'text', 'required' => false, 'span' => 'sm:col-span-2'],
            ['label' => 'NIT', 'name' => 'nit', 'type' => 'text', 'required' => false, 'span' => 'sm:col-span-2'],
            ['label' => 'Digito Verificacion', 'name' => 'digito_verificacion', 'type' => 'text', 'required' => false, 'span' => 'sm:col-span-1'],
            ['label' => 'Tercero Contable', 'name' => 'tercero_contable', 'type' => 'text', 'required' => false, 'span' => 'sm:col-span-3'],
            ['label' => 'Codigo FTech', 'name' => 'codigo_ftech', 'type' => 'text', 'required' => false, 'span' => 'sm:col-span-2'],
            ['label' => 'Cuenta PUC', 'name' => 'puc_id', 'type' => 'select', 'required' => false, 'span' => 'sm:col-span-4', 'options_key' => 'puc'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'puc' => Puc::orderBy('cuenta')->get(),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'codigo_pila' => ['nullable', 'string', 'max:10'],
            'nit' => ['nullable', 'string', 'max:20'],
            'digito_verificacion' => ['nullable', 'string', 'max:2'],
            'tercero_contable' => ['nullable', 'string', 'max:50'],
            'codigo_ftech' => ['nullable', 'string', 'max:20'],
            'puc_id' => ['nullable', 'exists:puc,id'],
        ];
    }
}
