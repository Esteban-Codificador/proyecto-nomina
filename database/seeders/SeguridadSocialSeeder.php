<?php

namespace Database\Seeders;

use App\Models\Admin\Afp;
use App\Models\Admin\Eps;
use App\Models\Admin\Arl;
use App\Models\Admin\CajaCompensacion;
use App\Models\Admin\OperadorPila;
use App\Models\Admin\RiesgoProfesional;
use Illuminate\Database\Seeder;

class SeguridadSocialSeeder extends Seeder
{
    public function run(): void
    {
        // AFP - Fondos de Pensión
        $afps = [
            ['nombre' => 'Porvenir', 'codigo_pila' => '230301', 'nit' => '800224808'],
            ['nombre' => 'Protección', 'codigo_pila' => '230201', 'nit' => '800138188'],
            ['nombre' => 'Colfondos', 'codigo_pila' => '230401', 'nit' => '800198644'],
            ['nombre' => 'Skandia', 'codigo_pila' => '230501', 'nit' => '800229739'],
            ['nombre' => 'Colpensiones', 'codigo_pila' => '25-1', 'nit' => '900336004'],
        ];
        foreach ($afps as $afp) {
            Afp::updateOrCreate(['codigo_pila' => $afp['codigo_pila']], $afp);
        }

        // EPS
        $epsList = [
            ['nombre' => 'Nueva EPS', 'codigo_pila' => 'EPS037', 'nit' => '900156264'],
            ['nombre' => 'Sura EPS', 'codigo_pila' => 'EPS010', 'nit' => '800088702'],
            ['nombre' => 'Sanitas', 'codigo_pila' => 'EPS005', 'nit' => '800251440'],
            ['nombre' => 'Compensar EPS', 'codigo_pila' => 'EPS008', 'nit' => '860066942'],
            ['nombre' => 'Famisanar', 'codigo_pila' => 'EPS017', 'nit' => '830003564'],
            ['nombre' => 'Salud Total', 'codigo_pila' => 'EPS002', 'nit' => '800130907'],
            ['nombre' => 'Coosalud', 'codigo_pila' => 'EPS042', 'nit' => '900226715'],
            ['nombre' => 'Mutual Ser', 'codigo_pila' => 'EPS048', 'nit' => '900914254'],
            ['nombre' => 'Aliansalud', 'codigo_pila' => 'EPS001', 'nit' => '830113831'],
        ];
        foreach ($epsList as $eps) {
            Eps::updateOrCreate(['codigo_pila' => $eps['codigo_pila']], $eps);
        }

        // ARL
        $arls = [
            ['nombre' => 'Sura ARL', 'codigo_pila' => '14-23', 'nit' => '890903790'],
            ['nombre' => 'Positiva ARL', 'codigo_pila' => '14-7', 'nit' => '860011153'],
            ['nombre' => 'Colmena ARL', 'codigo_pila' => '14-14', 'nit' => '860002184'],
            ['nombre' => 'Bolívar ARL', 'codigo_pila' => '14-17', 'nit' => '860002503'],
            ['nombre' => 'Axa Colpatria ARL', 'codigo_pila' => '14-8', 'nit' => '860002180'],
            ['nombre' => 'Liberty ARL', 'codigo_pila' => '14-16', 'nit' => '860026732'],
            ['nombre' => 'Alfa ARL', 'codigo_pila' => '14-21', 'nit' => '860037013'],
            ['nombre' => 'Aurora ARL', 'codigo_pila' => '14-9', 'nit' => '800000804'],
            ['nombre' => 'Equidad Seguros ARL', 'codigo_pila' => '14-15', 'nit' => '860000543'],
        ];
        foreach ($arls as $arl) {
            Arl::updateOrCreate(['codigo_pila' => $arl['codigo_pila']], $arl);
        }

        // Cajas de Compensación
        $cajas = [
            ['nombre' => 'Compensar', 'codigo_pila' => 'CCF04', 'nit' => '860066942'],
            ['nombre' => 'Colsubsidio', 'codigo_pila' => 'CCF03', 'nit' => '860007336'],
            ['nombre' => 'Cafam', 'codigo_pila' => 'CCF02', 'nit' => '860013570'],
            ['nombre' => 'Comfenalco Antioquia', 'codigo_pila' => 'CCF06', 'nit' => '890900842'],
            ['nombre' => 'Comfama', 'codigo_pila' => 'CCF05', 'nit' => '890900841'],
            ['nombre' => 'Comfandi', 'codigo_pila' => 'CCF15', 'nit' => '890303208'],
            ['nombre' => 'Comfenalco Valle', 'codigo_pila' => 'CCF51', 'nit' => '890303093'],
            ['nombre' => 'Combarranquilla', 'codigo_pila' => 'CCF07', 'nit' => '890102044'],
        ];
        foreach ($cajas as $caja) {
            CajaCompensacion::updateOrCreate(['codigo_pila' => $caja['codigo_pila']], $caja);
        }

        // Operadores PILA
        $operadores = [
            ['nombre' => 'SOI', 'url_login' => 'https://www.soi.com.co'],
            ['nombre' => 'Aportes en Línea', 'url_login' => 'https://www.abortesenlinea.com'],
            ['nombre' => 'Mi Planilla', 'url_login' => 'https://www.miplanilla.com'],
            ['nombre' => 'Asopagos', 'url_login' => 'https://www.asopagos.com'],
            ['nombre' => 'Simple', 'url_login' => 'https://www.simple.com.co'],
        ];
        foreach ($operadores as $op) {
            OperadorPila::updateOrCreate(['nombre' => $op['nombre']], $op);
        }

        // Riesgos Profesionales (Niveles I al V)
        $riesgos = [
            ['nivel' => 'I', 'porcentaje' => 0.522],
            ['nivel' => 'II', 'porcentaje' => 1.044],
            ['nivel' => 'III', 'porcentaje' => 2.436],
            ['nivel' => 'IV', 'porcentaje' => 4.350],
            ['nivel' => 'V', 'porcentaje' => 6.960],
        ];
        foreach ($riesgos as $riesgo) {
            RiesgoProfesional::updateOrCreate(['nivel' => $riesgo['nivel']], $riesgo);
        }
    }
}
