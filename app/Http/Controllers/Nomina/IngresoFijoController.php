<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Admin\TipoIngreso;
use App\Models\Clientes\Asociado;
use App\Models\Nomina\IngresoFijo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IngresoFijoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = IngresoFijo::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'nomina.ingresos-fijos';
    protected string $title = 'Ingreso Fijo';
    protected array $searchFields = [];

    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = IngresoFijo::with(['asociado', 'tipoIngreso'])
            ->where('empresa_cliente_id', $empresaId);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('asociado', fn ($q) => $q
                ->where('documento', 'ilike', "%{$s}%")
                ->orWhere('nombres', 'ilike', "%{$s}%")
                ->orWhere('apellidos', 'ilike', "%{$s}%")
            );
        }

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
            ['label' => 'Trabajador', 'key' => 'asociado.nombre_completo'],
            ['label' => 'Tipo Ingreso', 'key' => 'tipoIngreso.nombre'],
            ['label' => 'Valor Mensual', 'key' => 'valor_mensual', 'format' => 'decimal'],
            ['label' => 'Verificado', 'key' => 'verificado', 'type' => 'badge'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Asociado', 'name' => 'asociado_id', 'type' => 'select', 'required' => true, 'span' => 'sm:col-span-6', 'options_key' => 'asociados'],
            ['label' => 'Tipo Ingreso', 'name' => 'tipo_ingreso_id', 'type' => 'select', 'required' => true, 'span' => 'sm:col-span-3', 'options_key' => 'tipos_ingreso'],
            ['label' => 'Valor Mensual', 'name' => 'valor_mensual', 'type' => 'number', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Descripcion', 'name' => 'descripcion', 'type' => 'text', 'required' => false, 'span' => 'sm:col-span-6'],
            ['label' => 'Fecha Inicio', 'name' => 'fecha_inicio', 'type' => 'date', 'required' => false, 'span' => 'sm:col-span-3'],
            ['label' => 'Infinito', 'name' => 'infinito', 'type' => 'checkbox', 'required' => false, 'span' => 'sm:col-span-1'],
            ['label' => 'Verificado', 'name' => 'verificado', 'type' => 'checkbox', 'required' => false, 'span' => 'sm:col-span-1'],
        ];
    }

    protected function formExtras(): array
    {
        $empresaId = session('empresa_cliente_id');

        return [
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'tipos_ingreso' => TipoIngreso::orderBy('nombre')->get(),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'asociado_id' => ['required', 'exists:asociados,id'],
            'tipo_ingreso_id' => ['required', 'exists:tipos_ingreso,id'],
            'valor_mensual' => ['required', 'numeric', 'min:0'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'fecha_inicio' => ['nullable', 'date'],
            'infinito' => ['nullable', 'boolean'],
            'verificado' => ['nullable', 'boolean'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        if (session('contrato_empresa_id')) {
            $validated['contrato_empresa_id'] = session('contrato_empresa_id');
        }

        IngresoFijo::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = IngresoFijo::findOrFail($id);
        $validated = $request->validate($this->validationRules($id));
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        if (session('contrato_empresa_id')) {
            $validated['contrato_empresa_id'] = session('contrato_empresa_id');
        }

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }
}
