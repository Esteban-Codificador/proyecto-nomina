<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Admin\Departamento;

class CiudadController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Admin\Ciudad::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'admin.ciudades';
    protected string $title = 'Ciudad';
    protected array $searchFields = ['nombre', 'codigo_pila'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Departamento', 'key' => 'departamento.nombre', 'relation' => 'departamento.nombre'],
            ['label' => 'Codigo PILA', 'key' => 'codigo_pila'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    public function index(\Illuminate\Http\Request $request): \Illuminate\View\View
    {
        $query = $this->model::with('departamento');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'ilike', "%{$search}%")
                  ->orWhere('codigo_pila', 'ilike', "%{$search}%")
                  ->orWhereHas('departamento', fn ($q) => $q->where('nombre', 'ilike', "%{$search}%"));
            });
        }

        $query->orderBy($request->get('sort', 'nombre'), $request->get('direction', 'asc'));
        $items = $query->paginate(15)->withQueryString();

        return view("{$this->viewPrefix}.index", [
            'items' => $items,
            'title' => $this->title,
            'routePrefix' => $this->routePrefix,
            'headers' => $this->tableHeaders(),
        ]);
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Departamento', 'name' => 'departamento_id', 'type' => 'select', 'required' => true, 'span' => 'sm:col-span-3', 'options_key' => 'departamentos'],
            ['label' => 'Codigo PILA', 'name' => 'codigo_pila', 'type' => 'text', 'span' => 'sm:col-span-2'],
            ['label' => 'Codigo Banco Bogota', 'name' => 'codigo_banco_bogota', 'type' => 'text', 'span' => 'sm:col-span-2'],
        ];
    }

    protected function formExtras(): array
    {
        return ['departamentos' => Departamento::orderBy('nombre')->get()];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'departamento_id' => ['required', 'exists:departamentos,id'],
            'codigo_pila' => ['nullable', 'string', 'max:10'],
            'codigo_banco_bogota' => ['nullable', 'string', 'max:20'],
        ];
    }
}
