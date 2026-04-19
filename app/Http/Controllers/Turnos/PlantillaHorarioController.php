<?php

namespace App\Http\Controllers\Turnos;

use App\Http\Controllers\Controller;
use App\Http\Traits\CrudControllerTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlantillaHorarioController extends Controller
{
    use CrudControllerTrait;

    protected string $model = \App\Models\Turnos\PlantillaHorario::class;
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'turnos.plantillas';
    protected string $title = 'Plantilla Horario';
    protected array $searchFields = ['nombre'];

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre', 'sortable' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Nombre', 'name' => 'nombre', 'type' => 'text', 'required' => true, 'span' => 'sm:col-span-6'],
        ];
    }

    protected function validationRules(mixed $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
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
