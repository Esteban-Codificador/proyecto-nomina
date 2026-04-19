<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Módulos del sistema (basados en el legacy)
        $modules = [
            'admin',
            'clientes',
            'nomina',
            'zonatrabajador',
            'contabilidad',
            'informes',
            'inventario',
            'interventoria',
            'compras',
            'documental',
            'importar',
            'pagosenbancos',
        ];

        // Acciones CRUD estándar
        $actions = ['ver', 'crear', 'editar', 'eliminar', 'exportar'];

        // Crear permisos por módulo
        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::create(['name' => "{$module}.{$action}"]);
            }
        }

        // Permisos especiales
        $specialPermissions = [
            'admin.parametros',
            'admin.usuarios',
            'admin.roles',
            'nomina.liquidar',
            'nomina.cerrar_periodo',
            'nomina.generar_pila',
            'nomina.desprendibles',
            'clientes.contratos',
            'clientes.turnos',
            'clientes.novedades',
            'clientes.verificar',
            'informes.generar',
            'contabilidad.distribucion',
            'zonatrabajador.portal',
        ];

        foreach ($specialPermissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Roles del sistema (basados en sfet_aclroles del legacy)
        $superAdmin = Role::create(['name' => 'super-admin']);
        // Super admin tiene todos los permisos implícitamente con Spatie

        $admin = Role::create(['name' => 'administrador']);
        $admin->givePermissionTo(Permission::all());

        $coordinador = Role::create(['name' => 'coordinador']);
        $coordinador->givePermissionTo([
            'clientes.ver', 'clientes.crear', 'clientes.editar',
            'clientes.contratos', 'clientes.turnos', 'clientes.novedades',
            'nomina.ver',
            'informes.ver', 'informes.generar',
        ]);

        $analista = Role::create(['name' => 'analista_nomina']);
        $analista->givePermissionTo([
            'clientes.ver', 'clientes.editar',
            'clientes.novedades', 'clientes.turnos',
            'nomina.ver', 'nomina.crear', 'nomina.editar',
            'nomina.liquidar', 'nomina.desprendibles',
            'informes.ver', 'informes.generar',
        ]);

        $consulta = Role::create(['name' => 'consulta']);
        $consulta->givePermissionTo([
            'clientes.ver',
            'nomina.ver',
            'informes.ver',
        ]);

        $trabajador = Role::create(['name' => 'trabajador']);
        $trabajador->givePermissionTo([
            'zonatrabajador.portal',
        ]);
    }
}
