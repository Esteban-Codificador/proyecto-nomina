<?php

namespace App\Http\Controllers\Compras;

use App\Http\Controllers\Controller;
use App\Models\Compras\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProveedorController extends Controller
{
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'compras.proveedores';
    protected string $title = 'Proveedor';
    protected array $searchFields = ['nombre', 'nit'];

    public function index(Request $request): View
    {
        $query = Proveedor::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q
                ->where('nombre', 'ilike', "%{$s}%")
                ->orWhere('nit', 'ilike', "%{$s}%")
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
            'extras' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'nit' => ['nullable', 'string', 'max:50'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'regimen' => ['nullable', 'string', 'max:100'],
            'forma_pago' => ['nullable', 'string', 'max:100'],
            'plazo_entrega' => ['nullable', 'string', 'max:100'],
            'plazo_pago' => ['nullable', 'string', 'max:100'],
        ]);

        Proveedor::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function show(int $id): View
    {
        $item = Proveedor::with(['productos', 'ordenes'])->findOrFail($id);

        return view("{$this->viewPrefix}.show", [
            'item' => $item,
            'title' => $this->title,
            'routePrefix' => $this->routePrefix,
            'fields' => $this->formFields(),
        ]);
    }

    public function edit(int $id): View
    {
        $item = Proveedor::findOrFail($id);

        return view("{$this->viewPrefix}.form", [
            'title' => "Editar {$this->title}",
            'routePrefix' => $this->routePrefix,
            'item' => $item,
            'fields' => $this->formFields(),
            'extras' => [],
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = Proveedor::findOrFail($id);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'nit' => ['nullable', 'string', 'max:50'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'regimen' => ['nullable', 'string', 'max:100'],
            'forma_pago' => ['nullable', 'string', 'max:100'],
            'plazo_entrega' => ['nullable', 'string', 'max:100'],
            'plazo_pago' => ['nullable', 'string', 'max:100'],
        ]);

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = Proveedor::findOrFail($id);
        $item->delete();

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} eliminado correctamente.");
    }

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'NIT', 'key' => 'nit', 'sortable' => true],
            ['label' => 'Telefono', 'key' => 'telefono'],
            ['label' => 'Regimen', 'key' => 'regimen'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-4'],
            ['label' => 'NIT', 'name' => 'nit', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Telefono', 'name' => 'telefono', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Direccion', 'name' => 'direccion', 'type' => 'text', 'span' => 'sm:col-span-6'],
            ['label' => 'Regimen', 'name' => 'regimen', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Forma de Pago', 'name' => 'forma_pago', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Plazo Entrega', 'name' => 'plazo_entrega', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Plazo Pago', 'name' => 'plazo_pago', 'type' => 'text', 'span' => 'sm:col-span-3'],
        ];
    }
}
