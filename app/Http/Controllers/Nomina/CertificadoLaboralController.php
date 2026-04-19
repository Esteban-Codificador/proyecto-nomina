<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Asociado;
use App\Models\Nomina\CertificadoLaboral;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificadoLaboralController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = CertificadoLaboral::with('asociado')
            ->where('empresa_cliente_id', $empresaId);

        $items = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('nomina.certificados-laborales.index', compact('items'));
    }

    public function create(): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('nomina.certificados-laborales.form', [
            'item' => null,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asociado_id' => ['required', 'exists:asociados,id'],
            'motivo' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['empresa_cliente_id'] = session('empresa_cliente_id');
        $validated['fecha_peticion'] = now();

        CertificadoLaboral::create($validated);

        return redirect()->route('nomina.certificados-laborales.index')
            ->with('success', 'Certificado laboral creado correctamente.');
    }

    public function show(CertificadoLaboral $certificadoLaboral): View
    {
        $certificadoLaboral->load('asociado');

        return view('nomina.certificados-laborales.show', compact('certificadoLaboral'));
    }

    public function destroy(CertificadoLaboral $certificadoLaboral): RedirectResponse
    {
        $certificadoLaboral->delete();

        return redirect()->route('nomina.certificados-laborales.index')
            ->with('success', 'Certificado laboral eliminado correctamente.');
    }
}
