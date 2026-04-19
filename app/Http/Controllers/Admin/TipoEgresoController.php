<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Admin\Puc;

class TipoEgresoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\TipoEgreso::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.tipos-egreso';
    protected string $title = 'Tipo de Egreso';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Prestacional', 'key' => 'es_prestacional', 'badge' => true],
            ['label' => 'Habilitado', 'key' => 'habilitado', 'badge' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-4'],
            ['label' => 'Tipo Interno', 'name' => 'tipo_interno', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Es Prestacional', 'name' => 'es_prestacional', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Habilitado', 'name' => 'habilitado', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'NIT para Contabilizar', 'name' => 'nit_para_contabilizar', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'NIT', 'name' => 'nit', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'NIT Secundario', 'name' => 'nit_secundario', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Cuenta PUC', 'name' => 'puc_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'puc'],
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
            'tipo_interno' => ['nullable', 'string', 'max:50'],
            'es_prestacional' => ['boolean'],
            'habilitado' => ['boolean'],
            'nit_para_contabilizar' => ['nullable', 'string', 'max:20'],
            'nit' => ['nullable', 'string', 'max:20'],
            'nit_secundario' => ['nullable', 'string', 'max:20'],
            'puc_id' => ['nullable', 'exists:puc,id'],
        ];
    }
}
