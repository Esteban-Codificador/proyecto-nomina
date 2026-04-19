<?php

namespace App\Services;

use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\EmpresaCliente;
use App\Models\Nomina\Cesantia;
use App\Models\Nomina\Liquidacion;
use App\Models\Nomina\Prima;
use App\Models\Nomina\Vacacion;
use App\Models\SystemParameter;

/**
 * Calcula liquidación de contrato laboral.
 *
 * Genera proporcionales de: prima, cesantías, intereses cesantías,
 * vacaciones e indemnización según tipo de terminación.
 */
class LiquidacionService
{
    protected float $salarioMinimo;

    public function __construct()
    {
        $this->salarioMinimo = (float) SystemParameter::getValue('salario_minimo', 1423500);
    }

    /**
     * Calcular todos los componentes de una liquidación.
     */
    public function calcular(Liquidacion $liquidacion): Liquidacion
    {
        $contrato = $liquidacion->contratoAsociado;
        $empresa = $liquidacion->empresaCliente;

        if (!$contrato) {
            return $liquidacion;
        }

        $fechaInicio = $contrato->fecha_inicio;
        $fechaFinal = $liquidacion->fecha_final;
        $diasTotales = $fechaInicio->diffInDays($fechaFinal);
        $sueldo = $contrato->sueldo_base;

        // Prima proporcional (8.33% del salario por los días trabajados del semestre)
        $primaValor = ($sueldo / 360) * $this->diasSemestreActual($fechaFinal);

        // Cesantías proporcionales (8.33% del salario por días del año)
        $diasAnio = $this->diasAnioActual($fechaInicio, $fechaFinal);
        $cesantiasValor = ($sueldo / 360) * $diasAnio;

        // Intereses sobre cesantías (12% anual proporcional)
        $interesesCesantias = ($cesantiasValor * 0.12 * $diasAnio) / 360;

        // Vacaciones proporcionales (4.17% - 15 días por año)
        $vacacionesValor = ($sueldo / 720) * $diasTotales;

        // Totalizar
        $totalIngresos = $primaValor + $cesantiasValor + $interesesCesantias + $vacacionesValor;
        $totalNeto = $totalIngresos + ($liquidacion->indemnizacion ?? 0) - ($liquidacion->retencion_fuente ?? 0);

        $liquidacion->update([
            'total_dias' => $diasTotales,
            'total_ingresos' => $totalIngresos,
            'total_neto' => $totalNeto,
            'ingresos_nomina' => $totalIngresos,
        ]);

        return $liquidacion;
    }

    protected function diasSemestreActual(\Carbon\Carbon $fecha): int
    {
        $inicioSemestre = $fecha->month <= 6
            ? $fecha->copy()->startOfYear()
            : $fecha->copy()->month(7)->startOfMonth();

        return $inicioSemestre->diffInDays($fecha);
    }

    protected function diasAnioActual(\Carbon\Carbon $inicio, \Carbon\Carbon $fin): int
    {
        $inicioAnio = $fin->copy()->startOfYear();
        $desde = $inicio->gt($inicioAnio) ? $inicio : $inicioAnio;

        return $desde->diffInDays($fin);
    }
}
