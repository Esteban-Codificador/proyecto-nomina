<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Clientes\Oficio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CargoAsociadoController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Clientes\CargoAsociado::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'clientes.cargos-asociado';
    protected string $title = 'Cargo';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'CIIU', 'key' => 'ciiu'],
            ['label' => 'Oficio', 'key' => 'oficio.nombre', 'relation' => 'oficio.nombre'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'CIIU', 'name' => 'ciiu', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Funciones', 'name' => 'funciones', 'type' => 'textarea', 'span' => 'sm:col-span-3'],
            ['label' => 'Oficio', 'name' => 'oficio_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'oficios'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'oficios' => Oficio::orderBy('nombre')->get(),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'ciiu' => ['nullable', 'string', 'max:20'],
            'funciones' => ['nullable', 'string'],
            'oficio_id' => ['nullable', 'exists:oficios,id'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        $this->model::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = $this->model::findOrFail($id);
        $validated = $request->validate($this->validationRules($id));
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }
}
