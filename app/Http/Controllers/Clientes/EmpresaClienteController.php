<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Admin\Ciudad;
use App\Models\Admin\Departamento;
use App\Models\Admin\TipoEmpresa;

class EmpresaClienteController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Clientes\EmpresaCliente::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'clientes.empresas';
    protected string $title = 'Empresa / Proyecto';
    protected array $searchFields = ['nombre', 'nit', 'razon_social'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'NIT', 'key' => 'nit'],
            ['label' => 'Razon Social', 'key' => 'razon_social'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Nombre Completo', 'name' => 'nombre_completo', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Razon Social', 'name' => 'razon_social', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Sigla', 'name' => 'sigla', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'NIT', 'name' => 'nit', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Digito Verificacion', 'name' => 'digito_verificacion', 'type' => 'text', 'span' => 'sm:col-span-1'],
            ['label' => 'Representante', 'name' => 'representante', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Direccion', 'name' => 'direccion', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Telefono', 'name' => 'telefono', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Fax', 'name' => 'fax', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'CIIU', 'name' => 'ciiu', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Centro de Costos', 'name' => 'centro_costos', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Tipo Empresa', 'name' => 'tipo_empresa_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'tipos_empresa'],
            ['type' => 'location', 'departamento_name' => 'departamento_id', 'ciudad_name' => 'ciudad_id', 'departamento_label' => 'Departamento', 'ciudad_label' => 'Ciudad', 'options_key' => 'departamentos', 'span' => 'sm:col-span-3'],
            ['label' => 'Paga SENA', 'name' => 'paga_sena', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Paga ICBF', 'name' => 'paga_icbf', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Paga Caja', 'name' => 'paga_caja', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Paga Cesantias', 'name' => 'paga_cesantias', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Paga Prima', 'name' => 'paga_prima', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Paga Vacaciones', 'name' => 'paga_vacaciones', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Paga Salud', 'name' => 'paga_salud', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Paga Pension', 'name' => 'paga_pension', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Paga Riesgos', 'name' => 'paga_riesgos', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Exonerado', 'name' => 'exonerado', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Pago Aux. Transporte', 'name' => 'pago_aux_transporte', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Horas Jornada', 'name' => 'horas_jornada', 'type' => 'number', 'span' => 'sm:col-span-2'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'tipos_empresa' => TipoEmpresa::orderBy('nombre')->get(),
            'departamentos' => Departamento::orderBy('nombre')->get(),
        ];
    }

    public function store(\Illuminate\Http\Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate($this->validationRules());

        $empresa = $this->model::create($validated);

        // Auto-seleccionar la empresa recién creada si no hay ninguna en sesión
        if (!session()->has('empresa_cliente_id')) {
            session([
                'empresa_cliente_id' => $empresa->id,
                'empresa_nombre' => $empresa->nombre,
            ]);
        }

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "Empresa '{$empresa->nombre}' creada correctamente.");
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'nombre_completo' => ['nullable', 'string', 'max:255'],
            'razon_social' => ['nullable', 'string', 'max:255'],
            'sigla' => ['nullable', 'string', 'max:50'],
            'nit' => ['nullable', 'string', 'max:20'],
            'digito_verificacion' => ['nullable', 'string', 'max:5'],
            'representante' => ['nullable', 'string', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'fax' => ['nullable', 'string', 'max:50'],
            'ciiu' => ['nullable', 'string', 'max:20'],
            'centro_costos' => ['nullable', 'string', 'max:50'],
            'tipo_empresa_id' => ['nullable', 'exists:tipos_empresa,id'],
            'departamento_id' => ['nullable', 'exists:departamentos,id'],
            'ciudad_id' => ['nullable', 'exists:ciudades,id'],
            'paga_sena' => ['boolean'],
            'paga_icbf' => ['boolean'],
            'paga_caja' => ['boolean'],
            'paga_cesantias' => ['boolean'],
            'paga_prima' => ['boolean'],
            'paga_vacaciones' => ['boolean'],
            'paga_salud' => ['boolean'],
            'paga_pension' => ['boolean'],
            'paga_riesgos' => ['boolean'],
            'exonerado' => ['boolean'],
            'pago_aux_transporte' => ['boolean'],
            'horas_jornada' => ['nullable', 'integer'],
        ];
    }
}
