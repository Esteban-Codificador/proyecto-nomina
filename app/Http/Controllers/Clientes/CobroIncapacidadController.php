<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\CobroIncapacidad;
use App\Models\Clientes\Diagnostico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CobroIncapacidadController extends Controller
{
    protected string $viewPrefix = 'clientes.cobros-incapacidad';
    protected string $routePrefix = 'clientes.cobros-incapacidad';
    protected string $title = 'Cobro de Incapacidad';

    public function index(Request $request): View
    {
        $query = CobroIncapacidad::with('asociado')
            ->where('empresa_cliente_id', session('empresa_cliente_id'));

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('numero_incapacidad', 'ilike', "%{$search}%")
                  ->orWhereHas('asociado', fn ($q) => $q->where('nombre', 'ilike', "%{$search}%"));
            });
        }

        if ($request->filled('sort')) {
            $query->orderBy($request->sort, $request->get('direction', 'asc'));
        } else {
            $query->latest('id');
        }

        $items = $query->paginate(15)->withQueryString();

        return view('admin._crud.index', [
            'items' => $items,
            'title' => $this->title,
            'routePrefix' => $this->routePrefix,
            'headers' => $this->tableHeaders(),
        ]);
    }

    public function create(): View
    {
        return view('admin._crud.form', [
            'title' => "Crear {$this->title}",
            'routePrefix' => $this->routePrefix,
            'item' => null,
            'fields' => $this->formFields(),
            'extras' => $this->formExtras(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        CobroIncapacidad::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function edit(int $id): View
    {
        $item = CobroIncapacidad::findOrFail($id);

        return view('admin._crud.form', [
            'title' => "Editar {$this->title}",
            'routePrefix' => $this->routePrefix,
            'item' => $item,
            'fields' => $this->formFields(),
            'extras' => $this->formExtras(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = CobroIncapacidad::findOrFail($id);
        $validated = $request->validate($this->validationRules($id));
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = CobroIncapacidad::findOrFail($id);
        $item->delete();

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} eliminado correctamente.");
    }

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Asociado', 'key' => 'asociado.nombre', 'relation' => 'asociado.nombre'],
            ['label' => 'No. Incapacidad', 'key' => 'numero_incapacidad', 'sortable' => true],
            ['label' => 'Dias Empresa Cubre', 'key' => 'dias_empresa_cubre'],
            ['label' => 'Valor Empresa Cubre', 'key' => 'valor_empresa_cubre'],
            ['label' => 'Dias Entidad Cubre', 'key' => 'dias_entidad_cubre'],
            ['label' => 'Estado', 'key' => 'mayor_180', 'badge' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'No. Incapacidad', 'name' => 'numero_incapacidad', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Dias Empresa Cubre', 'name' => 'dias_empresa_cubre', 'type' => 'number', 'span' => 'sm:col-span-3'],
            ['label' => 'Valor Empresa Cubre', 'name' => 'valor_empresa_cubre', 'type' => 'number', 'span' => 'sm:col-span-3'],
            ['label' => 'Dias Entidad Cubre', 'name' => 'dias_entidad_cubre', 'type' => 'number', 'span' => 'sm:col-span-3'],
            ['label' => 'Valor Entidad Cubre', 'name' => 'valor_entidad_cubre', 'type' => 'number', 'span' => 'sm:col-span-3'],
            ['label' => 'Total Dias', 'name' => 'total_dias', 'type' => 'number', 'span' => 'sm:col-span-3'],
            ['label' => 'Mayor 180 Dias', 'name' => 'mayor_180', 'type' => 'checkbox', 'span' => 'sm:col-span-3'],
            ['label' => 'Asociado', 'name' => 'asociado_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'asociados'],
            ['label' => 'Diagnostico', 'name' => 'diagnostico_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'diagnosticos'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'asociados' => Asociado::where('empresa_cliente_id', session('empresa_cliente_id'))
                ->orderBy('nombre')
                ->get(),
            'diagnosticos' => Diagnostico::orderBy('nombre')->get(),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'numero_incapacidad' => ['nullable', 'string', 'max:50'],
            'dias_empresa_cubre' => ['nullable', 'integer'],
            'valor_empresa_cubre' => ['nullable', 'numeric'],
            'dias_entidad_cubre' => ['nullable', 'integer'],
            'valor_entidad_cubre' => ['nullable', 'numeric'],
            'total_dias' => ['nullable', 'integer'],
            'mayor_180' => ['boolean'],
            'asociado_id' => ['nullable', 'exists:asociados,id'],
            'diagnostico_id' => ['nullable', 'exists:diagnosticos,id'],
        ];
    }
}
