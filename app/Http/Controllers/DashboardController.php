<?php

namespace App\Http\Controllers;

use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\EmpresaCliente;
use App\Models\Clientes\Novedad;
use App\Models\Nomina\NominaMes;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');
        $hayEmpresas = \App\Models\Admin\TipoEmpresa::where('activo', true)->exists();

        // Si no hay empresa seleccionada, mostrar resumen general o wizard
        $stats = [];
        $contratosVencer = collect();
        $novedadesPendientes = collect();

        if ($empresaId) {
            $stats = [
                'empleados_activos' => ContratoAsociado::where('empresa_cliente_id', $empresaId)
                    ->where('estado', 'activo')->count(),
                'nominas_mes' => NominaMes::where('empresa_cliente_id', $empresaId)
                    ->where('anio', now()->year)
                    ->where('mes', now()->month)->count(),
                'novedades_pendientes' => Novedad::where('empresa_cliente_id', $empresaId)
                    ->where('estado', 'pendiente')->count(),
                'contratos_por_vencer' => ContratoAsociado::where('empresa_cliente_id', $empresaId)
                    ->where('estado', 'activo')
                    ->where('indefinido', false)
                    ->whereBetween('fecha_final', [now(), now()->addDays(30)])->count(),
            ];

            $contratosVencer = ContratoAsociado::with('asociado')
                ->where('empresa_cliente_id', $empresaId)
                ->where('estado', 'activo')
                ->where('indefinido', false)
                ->whereBetween('fecha_final', [now(), now()->addDays(60)])
                ->orderBy('fecha_final')
                ->limit(10)->get();

            $novedadesPendientes = Novedad::with(['asociado', 'tipoNovedad'])
                ->where('empresa_cliente_id', $empresaId)
                ->where('estado', 'pendiente')
                ->latest('created_at')
                ->limit(5)->get();
        }

        return view('dashboard.index', compact(
            'hayEmpresas', 'empresaId',
            'stats', 'contratosVencer', 'novedadesPendientes'
        ));
    }

    public function buscarEmpleado(Request $request): JsonResponse
    {
        $request->validate(['q' => 'required|string|min:2']);

        $empresaId = session('empresa_cliente_id');

        $resultados = Asociado::query()
            ->where('empresa_cliente_id', $empresaId)
            ->where(function ($query) use ($request) {
                $q = $request->q;
                $query->where('documento', 'ilike', "%{$q}%")
                    ->orWhere('nombres', 'ilike', "%{$q}%")
                    ->orWhere('apellidos', 'ilike', "%{$q}%");
            })
            ->select('id', 'documento', 'nombres', 'apellidos')
            ->limit(10)
            ->get()
            ->map(fn ($a) => [
                'id' => $a->id,
                'documento' => $a->documento,
                'nombre' => "{$a->nombres} {$a->apellidos}",
            ]);

        return response()->json($resultados);
    }
}
