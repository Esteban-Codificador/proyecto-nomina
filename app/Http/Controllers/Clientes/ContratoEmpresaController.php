<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Admin\TipoContratoLaboral;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContratoEmpresaController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Clientes\ContratoEmpresa::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'clientes.contratos-empresa';
    protected string $title = 'Contrato Empresa';
    protected array $searchFields = ['numero'];

    public function index(\Illuminate\Http\Request $request): \Illuminate\View\View
    {
        $query = $this->model::with('empresaCliente');

        if (session('empresa_cliente_id')) {
            $query->where('empresa_cliente_id', session('empresa_cliente_id'));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('numero', 'ilike', "%{$search}%")
                  ->orWhereHas('empresaCliente', fn ($eq) => $eq->where('nombre', 'ilike', "%{$search}%"));
            });
        }

        $query->orderBy($request->get('sort', 'fecha_inicio'), $request->get('direction', 'desc'));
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
            ['label' => 'Proyecto', 'key' => 'empresaCliente.nombre', 'relation' => 'empresaCliente.nombre', 'sortable' => false],
            ['label' => 'Numero', 'key' => 'numero', 'sortable' => true],
            ['label' => 'Fecha Inicio', 'key' => 'fecha_inicio', 'sortable' => true],
            ['label' => 'Fecha Final', 'key' => 'fecha_final'],
            ['label' => 'Estado', 'key' => 'estado', 'badge' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Proyecto', 'name' => 'empresa_cliente_id', 'type' => 'select', 'required' => true, 'span' => 'sm:col-span-6', 'options_key' => 'proyectos'],
            ['label' => 'Numero', 'name' => 'numero', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Fecha Inicio', 'name' => 'fecha_inicio', 'type' => 'date', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Fecha Final', 'name' => 'fecha_final', 'type' => 'date', 'span' => 'sm:col-span-3'],
            ['label' => 'Estado', 'name' => 'estado', 'type' => 'select', 'required' => true, 'span' => 'sm:col-span-3', 'options_key' => 'estados'],
            ['label' => 'Con Prorroga', 'name' => 'con_prorroga', 'type' => 'checkbox', 'span' => 'sm:col-span-3'],
            ['label' => 'Meses Prorroga', 'name' => 'meses_prorroga', 'type' => 'number', 'span' => 'sm:col-span-3'],
            ['label' => 'Tipo Contrato Laboral', 'name' => 'tipo_contrato_laboral_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'tipos_contrato'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'proyectos' => \App\Models\Clientes\EmpresaCliente::orderBy('nombre')->get(),
            'tipos_contrato' => TipoContratoLaboral::orderBy('nombre')->get(),
            'estados' => collect([
                (object) ['id' => 'activo', 'nombre' => 'Activo'],
                (object) ['id' => 'inactivo', 'nombre' => 'Inactivo'],
                (object) ['id' => 'finalizado', 'nombre' => 'Finalizado'],
            ]),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'empresa_cliente_id' => ['required', 'exists:empresas_cliente,id'],
            'numero' => ['nullable', 'string', 'max:50'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_final' => ['nullable', 'date'],
            'estado' => ['required', 'in:activo,inactivo,finalizado'],
            'con_prorroga' => ['boolean'],
            'meses_prorroga' => ['nullable', 'integer'],
            'tipo_contrato_laboral_id' => ['nullable', 'exists:tipos_contrato_laboral,id'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = array_filter(
            $request->validate($this->validationRules()),
            fn ($v) => $v !== null
        );

        $this->model::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = $this->model::findOrFail($id);
        $validated = $request->validate($this->validationRules($id));

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }
}
