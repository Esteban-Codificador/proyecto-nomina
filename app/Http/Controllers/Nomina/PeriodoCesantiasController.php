<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Admin\FormaPago;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Nomina\PeriodoCesantias;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PeriodoCesantiasController extends Controller
{
    use CrudControllerTrait;

    protected string $model = PeriodoCesantias::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'nomina.periodos-cesantias';
    protected string $title = 'Periodo de Cesantias';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Fecha Inicio', 'key' => 'fecha_inicio', 'sortable' => true],
            ['label' => 'Fecha Final', 'key' => 'fecha_final', 'sortable' => true],
            ['label' => 'Verificado', 'key' => 'verificado', 'type' => 'badge'],
            ['label' => 'Consignada', 'key' => 'consignada_en_fondo', 'type' => 'badge'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-4'],
            ['label' => 'Fecha Inicio', 'name' => 'fecha_inicio', 'type' => 'date', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Fecha Final', 'name' => 'fecha_final', 'type' => 'date', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Verificado', 'name' => 'verificado', 'type' => 'checkbox', 'required' => false, 'span' => 'sm:col-span-1'],
            ['label' => 'Consignada en Fondo', 'name' => 'consignada_en_fondo', 'type' => 'checkbox', 'required' => false, 'span' => 'sm:col-span-1'],
        ];
    }

    protected function formExtras(): array
    {
        $empresaId = session('empresa_cliente_id');

        return [
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
            'contratos_empresa' => ContratoEmpresa::where('empresa_cliente_id', $empresaId)->get(),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_final' => ['required', 'date'],
            'verificado' => ['nullable', 'boolean'],
            'consignada_en_fondo' => ['nullable', 'boolean'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        PeriodoCesantias::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = PeriodoCesantias::findOrFail($id);
        $validated = $request->validate($this->validationRules($id));
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }
}
