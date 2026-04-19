<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            // Fase 0: Sistema
            RolesAndPermissionsSeeder::class,
            ModulePermissionsSeeder::class,
            SystemParametersSeeder::class,

            // Fase 1: Datos Maestros
            DepartamentosYCiudadesSeeder::class,
            SeguridadSocialSeeder::class,
            BancosSeeder::class,
            CatalogosGeneralesSeeder::class,
        ]);

        // Crear usuario super-admin por defecto
        $admin = User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@nomina.local',
            'is_active' => true,
        ]);
        $admin->assignRole('super-admin');
    }
}
