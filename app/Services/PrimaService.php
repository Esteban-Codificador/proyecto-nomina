<?php

namespace App\Services;

use App\Models\Clientes\ContratoAsociado;
use App\Models\Nomina\Prima;

/**
 * Calcula prima de servicios.
 *
 * Legislación colombiana: 15 días de salario por semestre trabajado.
 * Se paga en junio y diciembre.
 */
class PrimaService
{
    public function calcular(Prima $prima): Prima
    {
        $contrato = $prima->contratoAsociado;

        if (!$contrato) {
            return $prima;
        }

        $promedioService = app(VacacionService::class);
        $promedios = (new \ReflectionMethod($promedioService, 'calcularPromedios'))
            ->invoke($promedioService, $contrato);

        $compensacion = $promedios['sueldo'] + $promedios['recargo_nocturno']
            + $promedios['horas_extras'] + $promedios['festivos_dominicales']
            + $promedios['otros_salariales'] + $promedios['auxilio_transporte'];

        $diasPrima = $prima->dias_primas ?: 0;
        $ausencias = $prima->ausencias + $prima->permiso_no_remunerado + $prima->suspension;
        $diasEfectivos = $diasPrima - $ausencias;

        $valorPrima = ($compensacion / 360) * $diasEfectivos;

        // Deducciones
        $salud = $valorPrima * 0.04;
        $pension = $valorPrima * 0.04;
        $totalEgresos = $salud + $pension;
        $totalNeto = $valorPrima - $totalEgresos + ($prima->correccion ?? 0);

        $prima->update([
            'compensacion_promedio' => $compensacion,
            'sueldo_base' => $contrato->sueldo_base,
            'total_ingresos' => $valorPrima,
            'salud' => $salud,
            'pension' => $pension,
            'legal' => $valorPrima,
            'total_egresos' => $totalEgresos,
            'total_neto' => $totalNeto,
            'ultimo_sueldo' => $contrato->sueldo_base,
            'pro_sueldo' => $promedios['sueldo'],
            'pro_recargo_nocturno' => $promedios['recargo_nocturno'],
            'pro_horas_extras' => $promedios['horas_extras'],
            'pro_festivos_dominicales' => $promedios['festivos_dominicales'],
            'pro_otros_salariales' => $promedios['otros_salariales'],
            'pro_auxilio_transporte' => $promedios['auxilio_transporte'],
        ]);

        return $prima;
    }
}
