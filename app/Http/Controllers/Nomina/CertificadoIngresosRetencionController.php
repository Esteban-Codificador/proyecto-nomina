<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Asociado;
use App\Models\Nomina\CertificadoIngresosRetencion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificadoIngresosRetencionController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = CertificadoIngresosRetencion::with('asociado')
            ->where('empresa_cliente_id', $empresaId);

        $items = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('nomina.certificados-ingresos-retencion.index', compact('items'));
    }

    public function create(): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('nomina.certificados-ingresos-retencion.form', [
            'item' => null,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asociado_id' => ['required', 'exists:asociados,id'],
            'motivo' => ['nullable', 'string', 'max:500'],
            'anio' => ['required', 'integer', 'min:2000', 'max:2100'],
        ]);

        $validated['empresa_cliente_id'] = session('empresa_cliente_id');
        $validated['fecha_peticion'] = now();

        CertificadoIngresosRetencion::create($validated);

        return redirect()->route('nomina.certificados-ingresos-retencion.index')
            ->with('success', 'Certificado de ingresos y retencion creado correctamente.');
    }

    public function show(CertificadoIngresosRetencion $certificadoIngresosRetencion): View
    {
        $certificadoIngresosRetencion->load('asociado');

        return view('nomina.certificados-ingresos-retencion.show', compact('certificadoIngresosRetencion'));
    }

    public function destroy(CertificadoIngresosRetencion $certificadoIngresosRetencion): RedirectResponse
    {
        $certificadoIngresosRetencion->delete();

        return redirect()->route('nomina.certificados-ingresos-retencion.index')
            ->with('success', 'Certificado de ingresos y retencion eliminado correctamente.');
    }
}
