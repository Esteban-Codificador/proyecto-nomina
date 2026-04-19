<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Admin\Afp;
use App\Models\Admin\Eps;
use App\Models\Clientes\Asociado;
use App\Models\Nomina\TrasladoAdministradora;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrasladoAdministradoraController extends Controller
{
    use CrudControllerTrait;

    protected string $model = TrasladoAdministradora::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'nomina.traslados';
    protected string $title = 'Traslado Administradora';
    protected array $searchFields = [];

    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = TrasladoAdministradora::with(['asociado', 'eps', 'afp'])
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
            ['label' => 'Fecha Traslado', 'key' => 'fecha_traslado', 'sortable' => true],
            ['label' => 'Tipo', 'key' => 'tipo_traslado'],
            ['label' => 'Realizado', 'key' => 'realizado', 'type' => 'badge'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Asociado', 'name' => 'asociado_id', 'type' => 'select', 'required' => true, 'span' => 'sm:col-span-6', 'options_key' => 'asociados'],
            ['label' => 'Fecha Traslado', 'name' => 'fecha_traslado', 'type' => 'date', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Tipo Traslado', 'name' => 'tipo_traslado', 'type' => 'select', 'required' => true, 'span' => 'sm:col-span-3', 'options' => ['eps' => 'EPS', 'afp' => 'AFP']],
            ['label' => 'EPS', 'name' => 'eps_id', 'type' => 'select', 'required' => false, 'span' => 'sm:col-span-3', 'options_key' => 'eps'],
            ['label' => 'AFP', 'name' => 'afp_id', 'type' => 'select', 'required' => false, 'span' => 'sm:col-span-3', 'options_key' => 'afps'],
            ['label' => 'Realizado', 'name' => 'realizado', 'type' => 'checkbox', 'required' => false, 'span' => 'sm:col-span-2'],
        ];
    }

    protected function formExtras(): array
    {
        $empresaId = session('empresa_cliente_id');

        return [
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'eps' => Eps::orderBy('nombre')->get(),
            'afps' => Afp::orderBy('nombre')->get(),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'asociado_id' => ['required', 'exists:asociados,id'],
            'fecha_traslado' => ['required', 'date'],
            'tipo_traslado' => ['required', 'in:eps,afp'],
            'eps_id' => ['nullable', 'exists:eps,id'],
            'afp_id' => ['nullable', 'exists:afps,id'],
            'realizado' => ['nullable', 'boolean'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        TrasladoAdministradora::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = TrasladoAdministradora::findOrFail($id);
        $validated = $request->validate($this->validationRules($id));
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }
}
