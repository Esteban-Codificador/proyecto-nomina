<?php

namespace Database\Seeders;

use App\Models\Admin\Departamento;
use App\Models\Admin\Ciudad;
use Illuminate\Database\Seeder;

class DepartamentosYCiudadesSeeder extends Seeder
{
    public function run(): void
    {
        $departamentos = [
            ['nombre' => 'Amazonas', 'codigo_pila' => '91'],
            ['nombre' => 'Antioquia', 'codigo_pila' => '05'],
            ['nombre' => 'Arauca', 'codigo_pila' => '81'],
            ['nombre' => 'Atlántico', 'codigo_pila' => '08'],
            ['nombre' => 'Bolívar', 'codigo_pila' => '13'],
            ['nombre' => 'Boyacá', 'codigo_pila' => '15'],
            ['nombre' => 'Caldas', 'codigo_pila' => '17'],
            ['nombre' => 'Caquetá', 'codigo_pila' => '18'],
            ['nombre' => 'Casanare', 'codigo_pila' => '85'],
            ['nombre' => 'Cauca', 'codigo_pila' => '19'],
            ['nombre' => 'Cesar', 'codigo_pila' => '20'],
            ['nombre' => 'Chocó', 'codigo_pila' => '27'],
            ['nombre' => 'Córdoba', 'codigo_pila' => '23'],
            ['nombre' => 'Cundinamarca', 'codigo_pila' => '25'],
            ['nombre' => 'Guainía', 'codigo_pila' => '94'],
            ['nombre' => 'Guaviare', 'codigo_pila' => '95'],
            ['nombre' => 'Huila', 'codigo_pila' => '41'],
            ['nombre' => 'La Guajira', 'codigo_pila' => '44'],
            ['nombre' => 'Magdalena', 'codigo_pila' => '47'],
            ['nombre' => 'Meta', 'codigo_pila' => '50'],
            ['nombre' => 'Nariño', 'codigo_pila' => '52'],
            ['nombre' => 'Norte de Santander', 'codigo_pila' => '54'],
            ['nombre' => 'Putumayo', 'codigo_pila' => '86'],
            ['nombre' => 'Quindío', 'codigo_pila' => '63'],
            ['nombre' => 'Risaralda', 'codigo_pila' => '66'],
            ['nombre' => 'San Andrés', 'codigo_pila' => '88'],
            ['nombre' => 'Santander', 'codigo_pila' => '68'],
            ['nombre' => 'Sucre', 'codigo_pila' => '70'],
            ['nombre' => 'Tolima', 'codigo_pila' => '73'],
            ['nombre' => 'Valle del Cauca', 'codigo_pila' => '76'],
            ['nombre' => 'Vaupés', 'codigo_pila' => '97'],
            ['nombre' => 'Vichada', 'codigo_pila' => '99'],
            ['nombre' => 'Bogotá D.C.', 'codigo_pila' => '11'],
        ];

        foreach ($departamentos as $dep) {
            Departamento::updateOrCreate(['codigo_pila' => $dep['codigo_pila']], $dep);
        }

        // Ciudades capitales principales
        $ciudades = [
            ['11' => [['nombre' => 'Bogotá D.C.', 'codigo_pila' => '11001']]],
            ['05' => [
                ['nombre' => 'Medellín', 'codigo_pila' => '05001'],
                ['nombre' => 'Bello', 'codigo_pila' => '05088'],
                ['nombre' => 'Envigado', 'codigo_pila' => '05266'],
                ['nombre' => 'Itagüí', 'codigo_pila' => '05360'],
                ['nombre' => 'Sabaneta', 'codigo_pila' => '05631'],
                ['nombre' => 'Rionegro', 'codigo_pila' => '05615'],
            ]],
            ['08' => [['nombre' => 'Barranquilla', 'codigo_pila' => '08001'], ['nombre' => 'Soledad', 'codigo_pila' => '08758']]],
            ['13' => [['nombre' => 'Cartagena', 'codigo_pila' => '13001']]],
            ['15' => [['nombre' => 'Tunja', 'codigo_pila' => '15001'], ['nombre' => 'Duitama', 'codigo_pila' => '15238'], ['nombre' => 'Sogamoso', 'codigo_pila' => '15759']]],
            ['17' => [['nombre' => 'Manizales', 'codigo_pila' => '17001']]],
            ['18' => [['nombre' => 'Florencia', 'codigo_pila' => '18001']]],
            ['19' => [['nombre' => 'Popayán', 'codigo_pila' => '19001']]],
            ['20' => [['nombre' => 'Valledupar', 'codigo_pila' => '20001']]],
            ['23' => [['nombre' => 'Montería', 'codigo_pila' => '23001']]],
            ['25' => [
                ['nombre' => 'Soacha', 'codigo_pila' => '25754'],
                ['nombre' => 'Chía', 'codigo_pila' => '25175'],
                ['nombre' => 'Zipaquirá', 'codigo_pila' => '25899'],
                ['nombre' => 'Facatativá', 'codigo_pila' => '25269'],
                ['nombre' => 'Girardot', 'codigo_pila' => '25307'],
            ]],
            ['27' => [['nombre' => 'Quibdó', 'codigo_pila' => '27001']]],
            ['41' => [['nombre' => 'Neiva', 'codigo_pila' => '41001']]],
            ['44' => [['nombre' => 'Riohacha', 'codigo_pila' => '44001']]],
            ['47' => [['nombre' => 'Santa Marta', 'codigo_pila' => '47001']]],
            ['50' => [['nombre' => 'Villavicencio', 'codigo_pila' => '50001']]],
            ['52' => [['nombre' => 'Pasto', 'codigo_pila' => '52001']]],
            ['54' => [['nombre' => 'Cúcuta', 'codigo_pila' => '54001']]],
            ['63' => [['nombre' => 'Armenia', 'codigo_pila' => '63001']]],
            ['66' => [['nombre' => 'Pereira', 'codigo_pila' => '66001'], ['nombre' => 'Dosquebradas', 'codigo_pila' => '66170']]],
            ['68' => [['nombre' => 'Bucaramanga', 'codigo_pila' => '68001'], ['nombre' => 'Floridablanca', 'codigo_pila' => '68276'], ['nombre' => 'Barrancabermeja', 'codigo_pila' => '68081']]],
            ['70' => [['nombre' => 'Sincelejo', 'codigo_pila' => '70001']]],
            ['73' => [['nombre' => 'Ibagué', 'codigo_pila' => '73001']]],
            ['76' => [['nombre' => 'Cali', 'codigo_pila' => '76001'], ['nombre' => 'Buenaventura', 'codigo_pila' => '76109'], ['nombre' => 'Palmira', 'codigo_pila' => '76520']]],
            ['81' => [['nombre' => 'Arauca', 'codigo_pila' => '81001']]],
            ['85' => [['nombre' => 'Yopal', 'codigo_pila' => '85001']]],
            ['86' => [['nombre' => 'Mocoa', 'codigo_pila' => '86001']]],
            ['88' => [['nombre' => 'San Andrés', 'codigo_pila' => '88001']]],
            ['91' => [['nombre' => 'Leticia', 'codigo_pila' => '91001']]],
            ['94' => [['nombre' => 'Inírida', 'codigo_pila' => '94001']]],
            ['95' => [['nombre' => 'San José del Guaviare', 'codigo_pila' => '95001']]],
            ['97' => [['nombre' => 'Mitú', 'codigo_pila' => '97001']]],
            ['99' => [['nombre' => 'Puerto Carreño', 'codigo_pila' => '99001']]],
        ];

        foreach ($ciudades as $entry) {
            foreach ($entry as $codigoDep => $listaCiudades) {
                $dep = Departamento::where('codigo_pila', $codigoDep)->first();
                if ($dep) {
                    foreach ($listaCiudades as $ciudad) {
                        Ciudad::updateOrCreate(
                            ['codigo_pila' => $ciudad['codigo_pila']],
                            array_merge($ciudad, ['departamento_id' => $dep->id])
                        );
                    }
                }
            }
        }
    }
}
