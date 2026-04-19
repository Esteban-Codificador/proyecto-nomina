<?php

namespace Database\Seeders;

use App\Models\SystemParameter;
use Illuminate\Database\Seeder;

class SystemParametersSeeder extends Seeder
{
    public function run(): void
    {
        $params = [
            // Parámetros de nómina colombiana
            ['key' => 'salario_minimo', 'value' => '1423500', 'group' => 'nomina', 'description' => 'Salario mínimo legal vigente', 'type' => 'integer'],
            ['key' => 'auxilio_transporte', 'value' => '200000', 'group' => 'nomina', 'description' => 'Auxilio de transporte vigente', 'type' => 'integer'],
            ['key' => 'porcentaje_salud_empleado', 'value' => '4', 'group' => 'nomina', 'description' => 'Porcentaje aporte salud empleado', 'type' => 'integer'],
            ['key' => 'porcentaje_salud_empleador', 'value' => '8.5', 'group' => 'nomina', 'description' => 'Porcentaje aporte salud empleador', 'type' => 'string'],
            ['key' => 'porcentaje_pension_empleado', 'value' => '4', 'group' => 'nomina', 'description' => 'Porcentaje aporte pensión empleado', 'type' => 'integer'],
            ['key' => 'porcentaje_pension_empleador', 'value' => '12', 'group' => 'nomina', 'description' => 'Porcentaje aporte pensión empleador', 'type' => 'integer'],
            ['key' => 'porcentaje_parafiscal_sena', 'value' => '2', 'group' => 'nomina', 'description' => 'Porcentaje aporte SENA', 'type' => 'integer'],
            ['key' => 'porcentaje_parafiscal_icbf', 'value' => '3', 'group' => 'nomina', 'description' => 'Porcentaje aporte ICBF', 'type' => 'integer'],
            ['key' => 'porcentaje_parafiscal_caja', 'value' => '4', 'group' => 'nomina', 'description' => 'Porcentaje aporte caja compensación', 'type' => 'integer'],
            ['key' => 'tope_salarios_auxilio_transporte', 'value' => '2', 'group' => 'nomina', 'description' => 'Tope en SMLV para auxilio transporte', 'type' => 'integer'],

            // Parámetros del sistema
            ['key' => 'timezone', 'value' => 'America/Bogota', 'group' => 'sistema', 'description' => 'Zona horaria del sistema', 'type' => 'string'],
            ['key' => 'ano_fiscal', 'value' => '2026', 'group' => 'sistema', 'description' => 'Año fiscal actual', 'type' => 'integer'],
            ['key' => 'formato_fecha', 'value' => 'd/m/Y', 'group' => 'sistema', 'description' => 'Formato de fecha para visualización', 'type' => 'string'],
            ['key' => 'moneda', 'value' => 'COP', 'group' => 'sistema', 'description' => 'Moneda del sistema', 'type' => 'string'],
        ];

        foreach ($params as $param) {
            SystemParameter::updateOrCreate(
                ['key' => $param['key']],
                $param
            );
        }
    }
}
