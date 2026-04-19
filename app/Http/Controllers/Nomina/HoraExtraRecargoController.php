<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Nomina\HoraExtraRecargo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HoraExtraRecargoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = HoraExtraRecargo::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'nomina.horas-extras';
    protected string $title = 'Horas Extras y Recargos';
    protected array $searchFields = [];

    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = HoraExtraRecargo::with('contratoAsociado.asociado')
            ->where('empresa_cliente_id', $empresaId);

        if ($request->filled('sort')) {
            $query->orderBy($request->sort, $request->get('direction', 'asc'));
        } else {
            $query->latest('id');
        }

        $items = $query->paginate(15)->withQueryString();

        return view("{$this->viewPrefix}.index", [
            'items' => $items,
            'title' => $this->title,
            'routePrefix' => $this->routePrefix,
            'headers' => $this->tableHeaders(),
        ]);
    }

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Trabajador', 'key' => 'contratoAsociado.asociado.nombre_completo'],
            ['label' => 'Fecha', 'key' => 'fecha_realizadas', 'sortable' => true],
            ['label' => 'HE Diurna', 'key' => 'horas_extras_diurnas'],
            ['label' => 'HE Nocturna', 'key' => 'horas_extras_nocturnas'],
            ['label' => 'Verificado', 'key' => 'verificado', 'type' => 'badge'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Contrato Asociado', 'name' => 'contrato_asociado_id', 'type' => 'select', 'required' => true, 'span' => 'sm:col-span-6', 'options_key' => 'contratos'],
            ['label' => 'Fecha Realizadas', 'name' => 'fecha_realizadas', 'type' => 'date', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Horas Extras Diurnas', 'name' => 'horas_extras_diurnas', 'type' => 'number', 'required' => false, 'span' => 'sm:col-span-3'],
            ['label' => 'Horas Extras Nocturnas', 'name' => 'horas_extras_nocturnas', 'type' => 'number', 'required' => false, 'span' => 'sm:col-span-3'],
            ['label' => 'HE Diurna Festiva', 'name' => 'hora_extra_diurna_festiva', 'type' => 'number', 'required' => false, 'span' => 'sm:col-span-3'],
            ['label' => 'HE Nocturna Festiva', 'name' => 'horas_extras_nocturnas_festivas', 'type' => 'number', 'required' => false, 'span' => 'sm:col-span-3'],
            ['label' => 'Recargos Nocturnos', 'name' => 'recargos_nocturnos', 'type' => 'number', 'required' => false, 'span' => 'sm:col-span-3'],
            ['label' => 'Recargos Diurnos Festivos', 'name' => 'recargos_diurnos_festivos', 'type' => 'number', 'required' => false, 'span' => 'sm:col-span-3'],
            ['label' => 'Recargos Nocturnos Festivos', 'name' => 'recargos_nocturnos_festivos', 'type' => 'number', 'required' => false, 'span' => 'sm:col-span-3'],
            ['label' => 'Ordinarias', 'name' => 'ordinarias', 'type' => 'number', 'required' => false, 'span' => 'sm:col-span-3'],
            ['label' => 'Dias Presenciales', 'name' => 'dias_presenciales', 'type' => 'number', 'required' => false, 'span' => 'sm:col-span-3'],
            ['label' => 'Verificado', 'name' => 'verificado', 'type' => 'checkbox', 'required' => false, 'span' => 'sm:col-span-2'],
        ];
    }

    protected function formExtras(): array
    {
        $empresaId = session('empresa_cliente_id');

        return [
            'contratos' => ContratoAsociado::with('asociado')
                ->where('empresa_cliente_id', $empresaId)
                ->where('estado', 'activo')->get(),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'contrato_asociado_id' => ['required', 'exists:contratos_asociado,id'],
            'fecha_realizadas' => ['required', 'date'],
            'horas_extras_diurnas' => ['nullable', 'numeric', 'min:0'],
            'horas_extras_nocturnas' => ['nullable', 'numeric', 'min:0'],
            'hora_extra_diurna_festiva' => ['nullable', 'numeric', 'min:0'],
            'horas_extras_nocturnas_festivas' => ['nullable', 'numeric', 'min:0'],
            'recargos_nocturnos' => ['nullable', 'numeric', 'min:0'],
            'recargos_diurnos_festivos' => ['nullable', 'numeric', 'min:0'],
            'recargos_nocturnos_festivos' => ['nullable', 'numeric', 'min:0'],
            'ordinarias' => ['nullable', 'numeric', 'min:0'],
            'dias_presenciales' => ['nullable', 'numeric', 'min:0'],
            'verificado' => ['nullable', 'boolean'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        HoraExtraRecargo::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = HoraExtraRecargo::findOrFail($id);
        $validated = $request->validate($this->validationRules($id));
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }
}
