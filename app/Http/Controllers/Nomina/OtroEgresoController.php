<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Admin\TipoEgreso;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Nomina\OtroEgreso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OtroEgresoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = OtroEgreso::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'nomina.otros-egresos';
    protected string $title = 'Otro Egreso';
    protected array $searchFields = [];

    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = OtroEgreso::where('empresa_cliente_id', $empresaId);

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
            ['label' => 'Contrato Asociado', 'key' => 'contrato_asociado_id'],
            ['label' => 'Tipo Egreso', 'key' => 'tipo_egreso_id'],
            ['label' => 'Valor', 'key' => 'valor', 'format' => 'decimal'],
            ['label' => 'Verificado', 'key' => 'verificado', 'type' => 'badge'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Contrato Asociado', 'name' => 'contrato_asociado_id', 'type' => 'select', 'required' => true, 'span' => 'sm:col-span-6', 'options_key' => 'contratos'],
            ['label' => 'Tipo Egreso', 'name' => 'tipo_egreso_id', 'type' => 'select', 'required' => true, 'span' => 'sm:col-span-3', 'options_key' => 'tipos_egreso'],
            ['label' => 'Valor', 'name' => 'valor', 'type' => 'number', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Descripcion', 'name' => 'descripcion', 'type' => 'text', 'required' => false, 'span' => 'sm:col-span-6'],
            ['label' => 'Verificado', 'name' => 'verificado', 'type' => 'checkbox', 'required' => false, 'span' => 'sm:col-span-1'],
        ];
    }

    protected function formExtras(): array
    {
        $empresaId = session('empresa_cliente_id');

        return [
            'contratos' => ContratoAsociado::with('asociado')
                ->where('empresa_cliente_id', $empresaId)
                ->where('estado', 'activo')->get(),
            'tipos_egreso' => TipoEgreso::orderBy('nombre')->get(),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'contrato_asociado_id' => ['required', 'exists:contratos_asociado,id'],
            'tipo_egreso_id' => ['required', 'exists:tipos_egreso,id'],
            'valor' => ['required', 'numeric', 'min:0'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'verificado' => ['nullable', 'boolean'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        OtroEgreso::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = OtroEgreso::findOrFail($id);
        $validated = $request->validate($this->validationRules($id));
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }
}
