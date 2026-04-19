<?php

namespace App\Http\Controllers\Compras;

use App\Http\Controllers\Controller;
use App\Models\Compras\OrdenCompra;
use App\Models\Compras\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrdenCompraController extends Controller
{
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'compras.ordenes';
    protected string $title = 'Orden de Compra';
    protected array $searchFields = ['numero'];

    public function index(Request $request): View
    {
        $query = OrdenCompra::with(['proveedor']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('numero', 'ilike', "%{$s}%");
        }

        $query->orderByDesc('created_at');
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
            'numero' => ['nullable', 'string', 'max:100'],
            'proveedor_id' => ['required', 'exists:proveedores,id'],
            'observacion' => ['nullable', 'string'],
            'forma_pago' => ['nullable', 'string', 'max:100'],
            'plazo_entrega' => ['nullable', 'string', 'max:100'],
        ]);

        OrdenCompra::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creada correctamente.");
    }

    public function show(int $id): View
    {
        $item = OrdenCompra::with(['proveedor', 'detalles.producto'])->findOrFail($id);

        return view("{$this->viewPrefix}.show", [
            'item' => $item,
            'title' => $this->title,
            'routePrefix' => $this->routePrefix,
            'fields' => $this->formFields(),
        ]);
    }

    public function edit(int $id): View
    {
        $item = OrdenCompra::findOrFail($id);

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
        $item = OrdenCompra::findOrFail($id);

        $validated = $request->validate([
            'numero' => ['nullable', 'string', 'max:100'],
            'proveedor_id' => ['required', 'exists:proveedores,id'],
            'observacion' => ['nullable', 'string'],
            'forma_pago' => ['nullable', 'string', 'max:100'],
            'plazo_entrega' => ['nullable', 'string', 'max:100'],
        ]);

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizada correctamente.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = OrdenCompra::findOrFail($id);
        $item->delete();

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} eliminada correctamente.");
    }

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Numero', 'key' => 'numero', 'sortable' => true],
            ['label' => 'Proveedor', 'key' => 'proveedor.nombre'],
            ['label' => 'Forma Pago', 'key' => 'forma_pago'],
            ['label' => 'Plazo Entrega', 'key' => 'plazo_entrega'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Numero', 'name' => 'numero', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Proveedor', 'name' => 'proveedor_id', 'type' => 'select', 'required' => true, 'span' => 'sm:col-span-4', 'options_key' => 'proveedores'],
            ['label' => 'Forma de Pago', 'name' => 'forma_pago', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Plazo Entrega', 'name' => 'plazo_entrega', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Observacion', 'name' => 'observacion', 'type' => 'textarea', 'span' => 'sm:col-span-6'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'proveedores' => Proveedor::orderBy('nombre')->get(),
        ];
    }
}
