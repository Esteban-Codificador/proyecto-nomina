<?php

namespace App\Http\Controllers\Documental;

use App\Http\Controllers\Controller;
use App\Models\Documental\DocArea;
use App\Models\Documental\DocAsociacion;
use App\Models\Documental\DocLlegada;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocLlegadaController extends Controller
{
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'documental.llegada';
    protected string $title = 'Documento Entrada';
    protected array $searchFields = ['radicado', 'origen_nombre', 'asunto'];

    public function index(Request $request): View
    {
        $query = DocLlegada::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q
                ->where('radicado', 'ilike', "%{$s}%")
                ->orWhere('origen_nombre', 'ilike', "%{$s}%")
                ->orWhere('asunto', 'ilike', "%{$s}%")
            );
        }

        $query->orderByDesc('fecha_recibido');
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
            'fecha_recibido' => ['required', 'date'],
            'radicado' => ['nullable', 'string', 'max:100'],
            'numero_folios' => ['nullable', 'integer', 'min:0'],
            'origen_nombre' => ['nullable', 'string', 'max:255'],
            'asunto' => ['nullable', 'string'],
            'necesita_respuesta' => ['boolean'],
            'doc_area_id' => ['nullable', 'exists:doc_areas,id'],
            'doc_asociacion_id' => ['nullable', 'exists:doc_asociaciones,id'],
        ]);

        DocLlegada::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function show(int $id): View
    {
        $item = DocLlegada::with(['area', 'asociacion', 'respuestas'])->findOrFail($id);

        return view("{$this->viewPrefix}.show", [
            'item' => $item,
            'title' => $this->title,
            'routePrefix' => $this->routePrefix,
            'fields' => $this->formFields(),
        ]);
    }

    public function edit(int $id): View
    {
        $item = DocLlegada::findOrFail($id);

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
        $item = DocLlegada::findOrFail($id);

        $validated = $request->validate([
            'fecha_recibido' => ['required', 'date'],
            'radicado' => ['nullable', 'string', 'max:100'],
            'numero_folios' => ['nullable', 'integer', 'min:0'],
            'origen_nombre' => ['nullable', 'string', 'max:255'],
            'asunto' => ['nullable', 'string'],
            'necesita_respuesta' => ['boolean'],
            'doc_area_id' => ['nullable', 'exists:doc_areas,id'],
            'doc_asociacion_id' => ['nullable', 'exists:doc_asociaciones,id'],
        ]);

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = DocLlegada::findOrFail($id);
        $item->delete();

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} eliminado correctamente.");
    }

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Radicado', 'key' => 'radicado', 'sortable' => true],
            ['label' => 'Fecha Recibido', 'key' => 'fecha_recibido', 'sortable' => true],
            ['label' => 'Origen', 'key' => 'origen_nombre'],
            ['label' => 'Asunto', 'key' => 'asunto'],
            ['label' => 'Respuesta', 'key' => 'necesita_respuesta', 'badge' => true],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Fecha Recibido', 'name' => 'fecha_recibido', 'type' => 'date', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Radicado', 'name' => 'radicado', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'No. Folios', 'name' => 'numero_folios', 'type' => 'number', 'span' => 'sm:col-span-2'],
            ['label' => 'Origen', 'name' => 'origen_nombre', 'type' => 'text', 'span' => 'sm:col-span-4'],
            ['label' => 'Asunto', 'name' => 'asunto', 'type' => 'textarea', 'span' => 'sm:col-span-6'],
            ['label' => 'Necesita Respuesta', 'name' => 'necesita_respuesta', 'type' => 'checkbox', 'span' => 'sm:col-span-2'],
            ['label' => 'Area', 'name' => 'doc_area_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'areas'],
            ['label' => 'Asociacion', 'name' => 'doc_asociacion_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'asociaciones'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'areas' => DocArea::orderBy('nombre')->get(),
            'asociaciones' => DocAsociacion::orderBy('nombre')->get(),
        ];
    }
}
