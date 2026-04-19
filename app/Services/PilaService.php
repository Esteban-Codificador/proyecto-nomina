<?php

namespace App\Services;

use App\Models\Clientes\EmpresaCliente;
use App\Models\Nomina\NominaMes;
use App\Models\Nomina\SabanaMensual;
use App\Models\Nomina\SabanaSubmensual;

/**
 * Genera datos para planilla PILA (Planilla Integrada de Liquidación de Aportes).
 *
 * La PILA es el mecanismo colombiano para reportar y pagar aportes a
 * seguridad social (salud, pensión, ARL, caja compensación, SENA, ICBF).
 */
class PilaService
{
    /**
     * Generar datos PILA para un mes de nómina.
     *
     * @return array Datos estructurados para exportar como archivo plano
     */
    public function generarPila(NominaMes $nominaMes, EmpresaCliente $empresa): array
    {
        // Obtener todas las sábanas mensuales del período
        $sabanas = SabanaMensual::with(['contratoAsociado.asociado' => function ($q) {
                $q->with(['tipoDocumento', 'eps', 'afp', 'arl', 'cajaCompensacion']);
            }])
            ->where('empresa_cliente_id', $empresa->id)
            ->where('nomina_mes_id', $nominaMes->id)
            ->get();

        $registros = [];

        foreach ($sabanas as $sabana) {
            $asociado = $sabana->contratoAsociado?->asociado;
            $contrato = $sabana->contratoAsociado;

            if (!$asociado || !$contrato) {
                continue;
            }

            $registros[] = [
                // Tipo registro
                'tipo_registro' => '02',
                'secuencia' => count($registros) + 1,
                // Identificación cotizante
                'tipo_documento' => $asociado->tipoDocumento?->nombre ?? 'CC',
                'numero_documento' => $asociado->documento,
                'tipo_cotizante' => '01', // Dependiente
                'subtipo_cotizante' => '00',
                // Datos personales
                'nombres' => $asociado->nombres,
                'apellidos' => $asociado->apellidos,
                // Novedades PILA
                'ingreso' => $sabana->pila_ingreso ? 'X' : '',
                'retiro' => $sabana->pila_retiro ? 'X' : '',
                'sln_inicio' => $sabana->pila_dias_sln > 0 ? 'X' : '',
                // Días cotizados
                'dias_pension' => $sabana->pila_dias_pension,
                'dias_salud' => $sabana->pila_dias_salud,
                'dias_arl' => $sabana->pila_dias_riesgos,
                'dias_caja' => $sabana->pila_dias_caja,
                // IBC
                'ibc_pension' => $sabana->pila_ibc_pension,
                'ibc_salud' => $sabana->pila_ibc_salud,
                'ibc_arl' => $sabana->pila_ibc_riesgos,
                'ibc_caja' => $sabana->pila_ibc_caja,
                // Tarifa
                'tarifa_pension' => 16,
                'tarifa_salud' => 12.5,
                'tarifa_arl' => $contrato->nivelRiesgo?->porcentaje ?? 0.522,
                'tarifa_caja' => 4,
                // Aportes
                'aporte_pension' => $sabana->pension_empleado + $sabana->pension_empresa,
                'aporte_salud' => $sabana->salud_empleado + $sabana->salud_empresa,
                'aporte_arl' => $sabana->riesgos,
                'aporte_caja' => $sabana->pila_ibc_caja * 0.04,
                // Entidades
                'codigo_eps' => $asociado->eps?->codigo_pila,
                'codigo_afp' => $asociado->afp?->codigo_pila,
                'codigo_arl' => $asociado->arl?->codigo_pila,
                'codigo_caja' => $asociado->cajaCompensacion?->codigo_pila,
                // Sueldo
                'salario_basico' => $contrato->sueldo_base,
                'salario_integral' => $contrato->salario_integral ? 'S' : 'N',
            ];
        }

        return [
            'encabezado' => [
                'tipo_registro' => '01',
                'anio' => $nominaMes->anio,
                'mes' => $nominaMes->mes,
                'nit_aportante' => $empresa->nit,
                'razon_social' => $empresa->razon_social ?? $empresa->nombre,
                'total_cotizantes' => count($registros),
            ],
            'registros' => $registros,
        ];
    }
}
