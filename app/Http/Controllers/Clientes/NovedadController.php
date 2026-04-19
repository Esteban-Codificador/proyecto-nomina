<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Models\Admin\MotivoRetiro;
use App\Models\Admin\TipoNovedad;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\Novedad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NovedadController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = Novedad::with(['asociado', 'tipoNovedad'])
            ->where('empresa_cliente_id', $empresaId);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q
                ->whereHas('asociado', fn ($aq) => $aq
                    ->where('documento', 'ilike', "%{$s}%")
                    ->orWhere('nombres', 'ilike', "%{$s}%")
                    ->orWhere('apellidos', 'ilike', "%{$s}%"))
                ->orWhere('descripcion', 'ilike', "%{$s}%")
            );
        }

        if ($request->filled('tipo')) {
            $query->where('tipo_novedad_id', $request->tipo);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $query->orderByDesc('fecha_inicio');
        $items = $query->paginate(15)->withQueryString();
        $tipos = TipoNovedad::orderBy('nombre')->get();

        return view('clientes.novedades.index', compact('items', 'tipos'));
    }

    public function create(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('clientes.novedades.form', [
            'item' => null,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'tipos_novedad' => TipoNovedad::orderBy('nombre')->get(),
            'motivos_retiro' => MotivoRetiro::orderBy('nombre')->get(),
            'contratos' => ContratoAsociado::with('asociado')
                ->where('empresa_cliente_id', $empresaId)
                ->where('estado', 'activo')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asociado_id' => ['required', 'exists:asociados,id'],
            'tipo_novedad_id' => ['required', 'exists:tipos_novedad,id'],
            'contrato_asociado_id' => ['nullable', 'exists:contratos_asociado,id'],
            'descripcion' => ['nullable', 'string'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'total_dias' => ['nullable', 'integer', 'min:0'],
            'estado' => ['required', 'in:pendiente,aprobada,rechazada'],
            'observaciones' => ['nullable', 'string'],
            'motivo_retiro_id' => ['nullable', 'exists:motivos_retiro,id'],
            'diagnostico_codigo' => ['nullable', 'string', 'max:20'],
        ]);

        $validated['empresa_cliente_id'] = session('empresa_cliente_id');
        $validated['contrato_empresa_id'] = session('contrato_empresa_id') ?? null;
        $validated['fecha_creacion'] = now();

        Novedad::create($validated);

        return redirect()->route('clientes.novedades.index')
            ->with('success', 'Novedad creada correctamente.');
    }

    public function show(Novedad $novedad): View
    {
        $novedad->load(['asociado', 'tipoNovedad', 'contratoAsociado', 'motivoRetiro', 'cobrosIncapacidad']);

        return view('clientes.novedades.show', compact('novedad'));
    }

    public function edit(Novedad $novedad): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('clientes.novedades.form', [
            'item' => $novedad,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'tipos_novedad' => TipoNovedad::orderBy('nombre')->get(),
            'motivos_retiro' => MotivoRetiro::orderBy('nombre')->get(),
            'contratos' => ContratoAsociado::with('asociado')
                ->where('empresa_cliente_id', $empresaId)->get(),
        ]);
    }

    public function update(Request $request, Novedad $novedad): RedirectResponse
    {
        $validated = $request->validate([
            'tipo_novedad_id' => ['required', 'exists:tipos_novedad,id'],
            'contrato_asociado_id' => ['nullable', 'exists:contratos_asociado,id'],
            'descripcion' => ['nullable', 'string'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['nullable', 'date'],
            'total_dias' => ['nullable', 'integer', 'min:0'],
            'estado' => ['required', 'in:pendiente,aprobada,rechazada'],
            'observaciones' => ['nullable', 'string'],
            'verificado' => ['boolean'],
            'motivo_retiro_id' => ['nullable', 'exists:motivos_retiro,id'],
            'diagnostico_codigo' => ['nullable', 'string', 'max:20'],
        ]);

        $novedad->update($validated);

        return redirect()->route('clientes.novedades.index')
            ->with('success', 'Novedad actualizada correctamente.');
    }

    public function destroy(Novedad $novedad): RedirectResponse
    {
        $novedad->delete();

        return redirect()->route('clientes.novedades.index')
            ->with('success', 'Novedad eliminada correctamente.');
    }
}
