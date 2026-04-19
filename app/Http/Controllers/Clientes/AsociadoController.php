<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clientes\AsociadoRequest;
use App\Models\Admin\Afp;
use App\Models\Admin\Arl;
use App\Models\Admin\Banco;
use App\Models\Admin\CajaCompensacion;
use App\Models\Admin\Departamento;
use App\Models\Admin\Eps;
use App\Models\Admin\Profesion;
use App\Models\Admin\TipoDocumento;
use App\Models\Clientes\Asociado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AsociadoController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = Asociado::with(['tipoDocumento', 'eps', 'afp'])
            ->where('empresa_cliente_id', $empresaId);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q
                ->where('documento', 'ilike', "%{$s}%")
                ->orWhere('nombres', 'ilike', "%{$s}%")
                ->orWhere('apellidos', 'ilike', "%{$s}%")
            );
        }

        $query->orderBy($request->get('sort', 'apellidos'), $request->get('direction', 'asc'));

        $items = $query->paginate(15)->withQueryString();

        return view('clientes.asociados.index', compact('items'));
    }

    public function create(): View
    {
        return view('clientes.asociados.form', [
            'item' => null,
            ...$this->formData(),
        ]);
    }

    public function store(AsociadoRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['empresa_cliente_id'] = session('empresa_cliente_id');

        Asociado::create($data);

        return redirect()->route('clientes.asociados.index')
            ->with('success', 'Trabajador creado correctamente.');
    }

    public function show(Asociado $asociado): View
    {
        $asociado->load([
            'tipoDocumento', 'eps', 'afp', 'arl', 'cajaCompensacion', 'banco',
            'profesion', 'ciudadDomicilio.departamento', 'ciudadNacimiento.departamento',
            'contratos' => fn ($q) => $q->latest('fecha_inicio'),
            'hijos', 'estudios', 'novedades' => fn ($q) => $q->latest()->limit(5),
        ]);

        return view('clientes.asociados.show', compact('asociado'));
    }

    public function edit(Asociado $asociado): View
    {
        return view('clientes.asociados.form', [
            'item' => $asociado,
            ...$this->formData(),
        ]);
    }

    public function update(AsociadoRequest $request, Asociado $asociado): RedirectResponse
    {
        $asociado->update($request->validated());

        return redirect()->route('clientes.asociados.index')
            ->with('success', 'Trabajador actualizado correctamente.');
    }

    public function destroy(Asociado $asociado): RedirectResponse
    {
        $asociado->delete();

        return redirect()->route('clientes.asociados.index')
            ->with('success', 'Trabajador eliminado correctamente.');
    }

    protected function formData(): array
    {
        return [
            'tipos_documento' => TipoDocumento::orderBy('nombre')->get(),
            'departamentos' => Departamento::orderBy('nombre')->get(),
            'eps_list' => Eps::orderBy('nombre')->get(),
            'afp_list' => Afp::orderBy('nombre')->get(),
            'arl_list' => Arl::orderBy('nombre')->get(),
            'cajas' => CajaCompensacion::orderBy('nombre')->get(),
            'bancos' => Banco::orderBy('nombre')->get(),
            'profesiones' => Profesion::orderBy('nombre')->get(),
        ];
    }
}
