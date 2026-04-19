<?php

namespace App\Services;

use App\Models\Nomina\Cesantia;

/**
 * Calcula cesantías e intereses.
 *
 * Legislación colombiana:
 * - Cesantías: 1 mes de salario por año trabajado (8.33%)
 * - Intereses: 12% anual sobre cesantías
 */
class CesantiaService
{
    public function calcular(Cesantia $cesantia): Cesantia
    {
        $contrato = $cesantia->contratoAsociado;

        if (!$contrato) {
            return $cesantia;
        }

        $promedioService = app(VacacionService::class);
        $promedios = (new \ReflectionMethod($promedioService, 'calcularPromedios'))
            ->invoke($promedioService, $contrato);

        $compensacion = $promedios['sueldo'] + $promedios['recargo_nocturno']
            + $promedios['horas_extras'] + $promedios['festivos_dominicales']
            + $promedios['otros_salariales'] + $promedios['auxilio_transporte'];

        $diasTotales = $cesantia->total_dias ?: 0;
        $diasEfectivos = $diasTotales - $cesantia->dias_ausencias - $cesantia->dias_pnr - $cesantia->dias_suspension;

        // Cesantías = (salario mensual + auxilio transporte) * días / 360
        $totalCesantias = ($compensacion / 360) * $diasEfectivos;
        $totalCesantias += ($cesantia->correccion ?? 0);

        // Intereses = cesantías * 12% * días / 360
        $diasIntereses = $cesantia->dias_intereses ?: $diasEfectivos;
        $intereses = ($totalCesantias * 0.12 * $diasIntereses) / 360;

        $totalNeto = $totalCesantias + $intereses;

        $cesantia->update([
            'compensacion_promedio' => $compensacion,
            'total_cesantias' => $totalCesantias,
            'intereses' => $intereses,
            'total_ingresos' => $totalCesantias,
            'total_neto' => $totalNeto,
            'ultimo_sueldo' => $contrato->sueldo_base,
            'pro_sueldo' => $promedios['sueldo'],
            'pro_recargo_nocturno' => $promedios['recargo_nocturno'],
            'pro_horas_extras' => $promedios['horas_extras'],
            'pro_festivos_dominicales' => $promedios['festivos_dominicales'],
            'pro_otros_salariales' => $promedios['otros_salariales'],
            'pro_auxilio_transporte' => $promedios['auxilio_transporte'],
        ]);

        return $cesantia;
    }
}
