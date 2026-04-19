<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Admin\Puc;

class BancoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\Banco::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.bancos';
    protected string $title = 'Banco';
    protected array $searchFields = ['nombre', 'codigo_banco'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Codigo', 'key' => 'codigo_banco', 'sortable' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-4'],
            ['label' => 'Codigo Banco', 'name' => 'codigo_banco', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Cod. Bancolombia', 'name' => 'codigo_bancolombia', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Cod. Davivienda', 'name' => 'codigo_davivienda', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Cod. Caja Social', 'name' => 'codigo_caja_social', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Cod. Sudameris', 'name' => 'codigo_sudameris', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Cod. Interno', 'name' => 'codigo_interno', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Cod. FTech', 'name' => 'codigo_ftech', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Cuenta PUC', 'name' => 'puc_id', 'type' => 'select', 'span' => 'sm:col-span-4', 'options_key' => 'puc'],
        ];
    }

    protected function formExtras(): array
    {
        return ['puc' => Puc::orderBy('cuenta')->get()];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'codigo_banco' => ['nullable', 'string', 'max:20'],
            'codigo_bancolombia' => ['nullable', 'string', 'max:20'],
            'codigo_davivienda' => ['nullable', 'string', 'max:20'],
            'codigo_caja_social' => ['nullable', 'string', 'max:20'],
            'codigo_sudameris' => ['nullable', 'string', 'max:20'],
            'codigo_interno' => ['nullable', 'string', 'max:20'],
            'codigo_ftech' => ['nullable', 'string', 'max:20'],
            'puc_id' => ['nullable', 'exists:puc,id'],
        ];
    }
}
