<?php

namespace App\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Models\Inventario\ActivoFijo;
use App\Models\Inventario\ClasificacionActivo;
use App\Models\Inventario\TipoActivo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivoFijoController extends Controller
{
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'inventario.activos-fijos';
    protected string $title = 'Activo Fijo';
    protected array $searchFields = ['nombre', 'serial', 'numero_inventario'];

    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = ActivoFijo::with(['tipoActivo', 'clasificacion', 'estado'])
            ->where('empresa_cliente_id', $empresaId);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q
                ->where('nombre', 'ilike', "%{$s}%")
                ->orWhere('serial', 'ilike', "%{$s}%")
                ->orWhere('numero_inventario', 'ilike', "%{$s}%")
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

    public function create(): View
    {
        return view("{$this->viewPrefix}.form", [
            'title' => "Crear {$this->title}",
            'routePrefix' => $this->routePrefix,
            'item' => null,
            'fields' => $this->formFields(),
            'extras' => $this->formExtras(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'numero_inventario' => ['nullable', 'string', 'max:100'],
            'serial' => ['nullable', 'string', 'max:100'],
            'caracteristicas' => ['nullable', 'string'],
            'tipo_activo_id' => ['nullable', 'exists:tipos_activo,id'],
            'clasificacion_activo_id' => ['nullable', 'exists:clasificaciones_activo,id'],
            'estado_activo_id' => ['nullable', 'exists:estados_activo,id'],
        ]);

        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        ActivoFijo::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function show(int $id): View
    {
        $item = ActivoFijo::with([
            'tipoActivo', 'clasificacion', 'estado',
            'historialUbicacion', 'mantenimientos',
            'especificacionesFisicas', 'especificacionesSoftware',
        ])->findOrFail($id);

        return view("{$this->viewPrefix}.show", [
            'item' => $item,
            'title' => $this->title,
            'routePrefix' => $this->routePrefix,
            'fields' => $this->formFields(),
        ]);
    }

    public function edit(int $id): View
    {
        $item = ActivoFijo::findOrFail($id);

        return view("{$this->viewPrefix}.form", [
            'title' => "Editar {$this->title}",
            'routePrefix' => $this->routePrefix,
            'item' => $item,
            'fields' => $this->formFields(),
            'extras' => $this->formExtras(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = ActivoFijo::findOrFail($id);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'numero_inventario' => ['nullable', 'string', 'max:100'],
            'serial' => ['nullable', 'string', 'max:100'],
            'caracteristicas' => ['nullable', 'string'],
            'tipo_activo_id' => ['nullable', 'exists:tipos_activo,id'],
            'clasificacion_activo_id' => ['nullable', 'exists:clasificaciones_activo,id'],
            'estado_activo_id' => ['nullable', 'exists:estados_activo,id'],
        ]);

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = ActivoFijo::findOrFail($id);
        $item->delete();

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} eliminado correctamente.");
    }

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Serial', 'key' => 'serial', 'sortable' => true],
            ['label' => 'No. Inventario', 'key' => 'numero_inventario'],
            ['label' => 'Tipo', 'key' => 'tipo_activo.nombre'],
            ['label' => 'Estado', 'key' => 'estado.nombre', 'badge' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-4'],
            ['label' => 'No. Inventario', 'name' => 'numero_inventario', 'type' => 'text', 'span' => 'sm:col-span-4'],
            ['label' => 'Serial', 'name' => 'serial', 'type' => 'text', 'span' => 'sm:col-span-4'],
            ['label' => 'Tipo de Activo', 'name' => 'tipo_activo_id', 'type' => 'select', 'span' => 'sm:col-span-4', 'options_key' => 'tipos_activo'],
            ['label' => 'Clasificacion', 'name' => 'clasificacion_activo_id', 'type' => 'select', 'span' => 'sm:col-span-4', 'options_key' => 'clasificaciones'],
            ['label' => 'Estado', 'name' => 'estado_activo_id', 'type' => 'select', 'span' => 'sm:col-span-4', 'options_key' => 'estados'],
            ['label' => 'Caracteristicas', 'name' => 'caracteristicas', 'type' => 'textarea', 'span' => 'sm:col-span-6'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'tipos_activo' => TipoActivo::orderBy('nombre')->get(),
            'clasificaciones' => ClasificacionActivo::orderBy('nombre')->get(),
            'subclasificaciones' => collect(),
            'estados' => \App\Models\Inventario\EstadoActivo::orderBy('nombre')->get(),
        ];
    }
}
