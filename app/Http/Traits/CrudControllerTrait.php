<?php

namespace App\Http\Traits;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Trait para CRUDs simples de catálogos.
 *
 * El controlador que use este trait debe definir:
 * - protected string $model       (clase del modelo)
 * - protected string $viewPrefix  (prefijo de vistas: 'admin.afps')
 * - protected string $routePrefix (prefijo de rutas: 'admin.afps')
 * - protected string $title       (título para la UI: 'AFP')
 * - protected array $searchFields (campos para búsqueda: ['nombre'])
 * - protected function formFields(): array  (definición de campos del formulario)
 * - protected function tableHeaders(): array (definición de columnas de la tabla)
 * - protected function validationRules(mixed $id = null): array
 */
trait CrudControllerTrait
{
    public function index(Request $request): View
    {
        $query = $this->model::query();

        if ($request->filled('search') && !empty($this->searchFields)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                foreach ($this->searchFields as $field) {
                    $q->orWhere($field, 'ilike', "%{$search}%");
                }
            });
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
        $validated = array_filter(
            $request->validate($this->validationRules()),
            fn ($v) => $v !== null
        );

        $this->model::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function edit(int $id): View
    {
        $item = $this->model::findOrFail($id);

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
        $item = $this->model::findOrFail($id);
        $validated = $request->validate($this->validationRules($id));

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = $this->model::findOrFail($id);
        $item->delete();

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} eliminado correctamente.");
    }

    protected function formExtras(): array
    {
        return [];
    }
}
