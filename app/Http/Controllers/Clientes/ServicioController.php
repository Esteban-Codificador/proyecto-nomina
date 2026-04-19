<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use App\Models\Clientes\Subgerencia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Clientes\Servicio::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'clientes.servicios';
    protected string $title = 'Servicio';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Subgerencia', 'key' => 'subgerencia.nombre', 'relation' => 'subgerencia.nombre'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Subgerencia', 'name' => 'subgerencia_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'subgerencias'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'subgerencias' => Subgerencia::where('empresa_cliente_id', session('empresa_cliente_id'))
                ->orderBy('nombre')
                ->get(),
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'subgerencia_id' => ['nullable', 'exists:subgerencias,id'],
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
