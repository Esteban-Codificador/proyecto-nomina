<?php

namespace Database\Seeders;

use App\Models\ModulePermission;
use Illuminate\Database\Seeder;

class ModulePermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            ['module' => 'admin', 'description' => 'Configuración y datos maestros del sistema'],
            ['module' => 'clientes', 'description' => 'Gestión de empleados, contratos y capital humano'],
            ['module' => 'nomina', 'description' => 'Nómina, liquidaciones, prestaciones sociales'],
            ['module' => 'zonatrabajador', 'description' => 'Portal de autoservicio para trabajadores'],
            ['module' => 'contabilidad', 'description' => 'Perfiles contables y distribución de gastos'],
            ['module' => 'informes', 'description' => 'Reportes y exportaciones'],
            ['module' => 'inventario', 'description' => 'Gestión de activos fijos'],
            ['module' => 'interventoria', 'description' => 'Auditorías y autoevaluación'],
            ['module' => 'compras', 'description' => 'Órdenes de compra y proveedores'],
            ['module' => 'documental', 'description' => 'Gestión documental'],
            ['module' => 'importar', 'description' => 'Importación masiva de datos'],
            ['module' => 'pagosenbancos', 'description' => 'Generación de archivos planos bancarios'],
        ];

        foreach ($modules as $module) {
            ModulePermission::updateOrCreate(
                ['module' => $module['module']],
                $module
            );
        }
    }
}
