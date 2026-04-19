<?php

namespace Database\Seeders;

use App\Models\Admin\Banco;
use Illuminate\Database\Seeder;

class BancosSeeder extends Seeder
{
    public function run(): void
    {
        $bancos = [
            ['nombre' => 'Bancolombia', 'codigo_banco' => '007', 'codigo_bancolombia' => '007'],
            ['nombre' => 'Banco de Bogotá', 'codigo_banco' => '001'],
            ['nombre' => 'Banco Popular', 'codigo_banco' => '002'],
            ['nombre' => 'Banco de Occidente', 'codigo_banco' => '023'],
            ['nombre' => 'BBVA Colombia', 'codigo_banco' => '013'],
            ['nombre' => 'Banco Davivienda', 'codigo_banco' => '051', 'codigo_davivienda' => '051'],
            ['nombre' => 'Scotiabank Colpatria', 'codigo_banco' => '019'],
            ['nombre' => 'Banco AV Villas', 'codigo_banco' => '052'],
            ['nombre' => 'Banco Caja Social', 'codigo_banco' => '032', 'codigo_caja_social' => '032'],
            ['nombre' => 'Banco Agrario', 'codigo_banco' => '040'],
            ['nombre' => 'Banco GNB Sudameris', 'codigo_banco' => '012', 'codigo_sudameris' => '012'],
            ['nombre' => 'Banco Itaú', 'codigo_banco' => '006'],
            ['nombre' => 'Banco Pichincha', 'codigo_banco' => '060'],
            ['nombre' => 'Banco Falabella', 'codigo_banco' => '062'],
            ['nombre' => 'Nequi', 'codigo_banco' => '507'],
            ['nombre' => 'Daviplata', 'codigo_banco' => '551'],
            ['nombre' => 'Banco de la República', 'codigo_banco' => '000'],
        ];

        foreach ($bancos as $banco) {
            Banco::updateOrCreate(['codigo_banco' => $banco['codigo_banco']], $banco);
        }
    }
}
