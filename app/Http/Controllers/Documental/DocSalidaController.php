<?php

namespace App\Http\Controllers\Documental;

use App\Http\Controllers\Controller;
use App\Models\Documental\DocArea;
use App\Models\Documental\DocAsociacion;
use App\Models\Documental\DocSalida;
use App\Models\Documental\DocTipoDocumento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocSalidaController extends Controller
{
    protected string $viewPrefix = 'admin._crud';
    protected string $routePrefix = 'documental.salida';
    protected string $title = 'Documento Salida';
    protected array $searchFields = ['radicado', 'destino', 'concepto'];

    public function index(Request $request): View
    {
        $query = DocSalida::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q
                ->where('radicado', 'ilike', "%{$s}%")
                ->orWhere('destino', 'ilike', "%{$s}%")
                ->orWhere('concepto', 'ilike', "%{$s}%")
            );
        }

        $query->orderByDesc('fecha_elaboracion');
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
            'fecha_elaboracion' => ['required', 'date'],
            'radicado' => ['nullable', 'string', 'max:100'],
            'destino' => ['nullable', 'string', 'max:255'],
            'concepto' => ['nullable', 'string'],
            'quien_proyecta' => ['nullable', 'string', 'max:255'],
            'doc_tipo_documento_id' => ['nullable', 'exists:doc_tipos_documento,id'],
            'doc_area_id' => ['nullable', 'exists:doc_areas,id'],
            'doc_asociacion_id' => ['nullable', 'exists:doc_asociaciones,id'],
        ]);

        DocSalida::create($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} creado correctamente.");
    }

    public function show(int $id): View
    {
        $item = DocSalida::with(['tipoDocumento', 'area', 'asociacion'])->findOrFail($id);

        return view("{$this->viewPrefix}.show", [
            'item' => $item,
            'title' => $this->title,
            'routePrefix' => $this->routePrefix,
            'fields' => $this->formFields(),
        ]);
    }

    public function edit(int $id): View
    {
        $item = DocSalida::findOrFail($id);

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
        $item = DocSalida::findOrFail($id);

        $validated = $request->validate([
            'fecha_elaboracion' => ['required', 'date'],
            'radicado' => ['nullable', 'string', 'max:100'],
            'destino' => ['nullable', 'string', 'max:255'],
            'concepto' => ['nullable', 'string'],
            'quien_proyecta' => ['nullable', 'string', 'max:255'],
            'doc_tipo_documento_id' => ['nullable', 'exists:doc_tipos_documento,id'],
            'doc_area_id' => ['nullable', 'exists:doc_areas,id'],
            'doc_asociacion_id' => ['nullable', 'exists:doc_asociaciones,id'],
        ]);

        $item->update($validated);

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} actualizado correctamente.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = DocSalida::findOrFail($id);
        $item->delete();

        return redirect()->route("{$this->routePrefix}.index")
            ->with('success', "{$this->title} eliminado correctamente.");
    }

    protected function tableHeaders(): array
    {
        return [
            ['label' => 'Radicado', 'key' => 'radicado', 'sortable' => true],
            ['label' => 'Fecha Elaboracion', 'key' => 'fecha_elaboracion', 'sortable' => true],
            ['label' => 'Destino', 'key' => 'destino'],
            ['label' => 'Concepto', 'key' => 'concepto'],
            ['label' => 'Quien Proyecta', 'key' => 'quien_proyecta'],
            ['label' => 'Acciones', 'key' => 'actions'],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['label' => 'Fecha Elaboracion', 'name' => 'fecha_elaboracion', 'type' => 'date', 'required' => true, 'span' => 'sm:col-span-3'],
            ['label' => 'Radicado', 'name' => 'radicado', 'type' => 'text', 'span' => 'sm:col-span-3'],
            ['label' => 'Destino', 'name' => 'destino', 'type' => 'text', 'span' => 'sm:col-span-6'],
            ['label' => 'Concepto', 'name' => 'concepto', 'type' => 'textarea', 'span' => 'sm:col-span-6'],
            ['label' => 'Quien Proyecta', 'name' => 'quien_proyecta', 'type' => 'text', 'span' => 'sm:col-span-4'],
            ['label' => 'Tipo Documento', 'name' => 'doc_tipo_documento_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'tipos_documento'],
            ['label' => 'Area', 'name' => 'doc_area_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'areas'],
            ['label' => 'Asociacion', 'name' => 'doc_asociacion_id', 'type' => 'select', 'span' => 'sm:col-span-3', 'options_key' => 'asociaciones'],
        ];
    }

    protected function formExtras(): array
    {
        return [
            'tipos_documento' => DocTipoDocumento::orderBy('nombre')->get(),
            'areas' => DocArea::orderBy('nombre')->get(),
            'asociaciones' => DocAsociacion::orderBy('nombre')->get(),
        ];
    }
}
