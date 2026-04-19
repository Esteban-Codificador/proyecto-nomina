<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Admin\Puc;
use App\Models\Admin\TipoRetencion;

class TipoIngresoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\TipoIngreso::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.tipos-ingreso';
    protected string $title = 'Tipo de Ingreso';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Salarial', 'key' => 'es_salarial', 'badge' => true],
            ['label' => 'Habilitado', 'key' => 'habilitado', 'badge' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-4'],
            ['label' => 'Tipo Interno', 'name' => 'tipo_interno', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Es Salarial', 'name' => 'es_salarial', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Extra Nomina', 'name' => 'es_extra_nomina', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Habilitado', 'name' => 'habilitado', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Renta Exenta', 'name' => 'renta_exenta', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Cuenta PUC', 'name' => 'puc_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'puc'],
            ['label' => 'Tipo Retencion', 'name' => 'tipo_retencion_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'tipos_retencion'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'puc' => Puc::orderBy('cuenta')->get(),
            'tipos_retencion' => TipoRetencion::orderBy('nombre')->get(),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'tipo_interno' => ['nullable', 'string', 'max:50'],
            'es_salarial' => ['boolean'],
            'es_extra_nomina' => ['boolean'],
            'habilitado' => ['boolean'],
            'renta_exenta' => ['boolean'],
            'puc_id' => ['nullable', 'exists:puc,id'],
            'tipo_retencion_id' => ['nullable', 'exists:tipos_retencion,id'],
        ];
    }
}
