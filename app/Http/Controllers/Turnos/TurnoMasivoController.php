<?php

namespace App\Http\Controllers\Turnos;

use App\Http\Controllers\Controller;
use App\Models\Turnos\TurnoMasivo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TurnoMasivoController extends Controller
{
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'turnos.masivos';
    protected string $title = 'Turno Masivo';

    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = TurnoMasivo::where('empresa_cliente_id', $empresaId)
            ->orderByDesc('created_at');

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
            'anio' => ['required', 'integer'],
            'mes' => ['required', 'integer', 'min:1', 'max:12'],
            'hora_inicio_1' => ['required'],
            'hora_fin_1' => ['required'],
            'jornada_2' => ['boolean'],
            'hora_inicio_2' => ['nullable'],
            'hora_fin_2' => ['nullable'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $validated['empresa_cliente_id'] = session('empresa_cliente_id');
        $validated['usuario_creacion_id'] = auth()->id();

        TurnoMasivo::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function show(int $id): View
    {
        $item = TurnoMasivo::with(['trabajadores.contratoAsociado.asociado', 'dias'])->findOrFail($id);

        return view("{$this->viewPrefix}.show", [
            'item' => $item,
            'title' => $this->title,
            'routePrefix' => $this->routePrefix,
            'fields' => $this->formFields(),
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = TurnoMasivo::findOrFail($id);
        $item->delete();

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} eliminado correctamente.");
    }

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Anio', 'key' => 'anio', 'sortable' => true],
            ['label' => 'Mes', 'key' => 'mes', 'sortable' => true],
            ['label' => 'Hora Inicio', 'key' => 'hora_inicio_1'],
            ['label' => 'Hora Fin', 'key' => 'hora_fin_1'],
            ['label' => 'Observaciones', 'key' => 'observaciones'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Anio', 'name' => 'anio', 'type' => 'number', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Mes', 'name' => 'mes', 'type' => 'number', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Hora Inicio Jornada 1', 'name' => 'hora_inicio_1', 'type' => 'time', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Hora Fin Jornada 1', 'name' => 'hora_fin_1', 'type' => 'time', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Jornada 2', 'name' => 'jornada_2', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Hora Inicio Jornada 2', 'name' => 'hora_inicio_2', 'type' => 'time', 'span' => 'sm:col-span-3'],
            ['label' => 'Hora Fin Jornada 2', 'name' => 'hora_fin_2', 'type' => 'time', 'span' => 'sm:col-span-3'],
            ['label' => 'Observaciones', 'name' => 'observaciones', 'type' => 'textarea', 'span' => 'sm:col-span-6'],
        ];
    }
}
