<?php

namespace App\Http\Controllers\Turnos;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Turnos\TurnoAsociado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TurnoAsociadoController extends Controller
{
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'turnos.asociado';
    protected string $title = 'Turno';
    protected array $searchFields = [];

    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = TurnoAsociado::with(['asociado'])
            ->where('empresa_cliente_id', $empresaId);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q
                ->whereHas('asociado', fn ($aq) => $aq
                    ->where('nombres', 'ilike', "%{$s}%")
                    ->orWhere('apellidos', 'ilike', "%{$s}%")
                    ->orWhere('documento', 'ilike', "%{$s}%"))
            );
        }

        $query->orderByDesc('fecha_inicio');
        $items = $query->paginate(20)->withQueryString();

        return view("{$this->viewPrefix}.index", [
            'items' => $items,
            'title' => $this->title,
            'routePrefix' => $this->routePrefix,
            'headers' => $this->tableHeaders(),
        ]);
    }

    public function show(int $id): View
    {
        $item = TurnoAsociado::with(['asociado', 'contratoAsociado', 'turnoMasivo'])->findOrFail($id);

        return view("{$this->viewPrefix}.show", [
            'item' => $item,
            'title' => $this->title,
            'routePrefix' => $this->routePrefix,
            'fields' => $this->formFields(),
        ]);
    }

    public function create(): View
    {
        $empresaId = session('empresa_cliente_id');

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
            'asociado_id' => ['required', 'exists:asociados,id'],
            'contrato_asociado_id' => ['nullable', 'exists:contratos_asociado,id'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_salida' => ['required', 'date'],
            'tipo' => ['nullable', 'string'],
        ]);

        $validated['empresa_cliente_id'] = session('empresa_cliente_id');
        $validated['fecha_creacion'] = now();
        $validated['tipo'] = $validated['tipo'] ?? '0';

        TurnoAsociado::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function edit(int $id): View
    {
        $item = TurnoAsociado::findOrFail($id);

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
        $item = TurnoAsociado::findOrFail($id);

        $validated = $request->validate([
            'asociado_id' => ['required', 'exists:asociados,id'],
            'contrato_asociado_id' => ['nullable', 'exists:contratos_asociado,id'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_salida' => ['required', 'date'],
            'tipo' => ['nullable', 'string'],
        ]);

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = TurnoAsociado::findOrFail($id);
        $item->delete();

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} eliminado correctamente.");
    }

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Asociado', 'key' => 'asociado.nombres'],
            ['label' => 'Fecha Inicio', 'key' => 'fecha_inicio', 'sortable' => true],
            ['label' => 'Fecha Salida', 'key' => 'fecha_salida'],
            ['label' => 'Tipo', 'key' => 'tipo'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Asociado', 'name' => 'asociado_id', 'type' => 'select', 'required' => true, 'span' => 'sm:col-span-6', 'options_key' => 'asociados'],
            ['label' => 'Contrato', 'name' => 'contrato_asociado_id', 'type' => 'select', 'span' => 'sm:col-span-6', 'options_key' => 'contratos'],
            ['label' => 'Fecha Inicio', 'name' => 'fecha_inicio', 'type' => 'date', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Fecha Salida', 'name' => 'fecha_salida', 'type' => 'date', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Tipo', 'name' => 'tipo', 'type' => 'text', 'span' => 'sm:col-span-3'],
        ];
    }

    protected function formExtras(): array
    {
        $empresaId = session('empresa_cliente_id');

        return [
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'contratos' => ContratoAsociado::where('empresa_cliente_id', $empresaId)
                ->where('estado', 'activo')->get(),
        ];
    }
}
