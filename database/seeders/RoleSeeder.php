<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    // Acciones disponibles para los permisos
    // c: crear, r: ver, u: editar, d: eliminar
    private $acciones = [
        'c' => 'crear',
        'r' => 'ver',
        'u' => 'editar',
        'd' => 'eliminar',
    ];

    // Asigna permisos a un rol
    private function asignarPermisos(string $nombreRol, int $rolId, array $permisos)
    {
        $rol = Role::firstOrCreate(['name' => $nombreRol, 'id' => $rolId]);
        foreach ($permisos as $tabla => $accionStr) {
            foreach (str_split($accionStr) as $a) {
                $permiso = Permission::firstOrCreate([
                    'name' => "{$this->acciones[$a]} {$tabla}"
                ]);
                $rol->givePermissionTo($permiso);
            }
        }
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // id = 1
        $this->asignarPermisos('admin', 1, [
            'usuario'=> 'crud',
            'personal' => 'crud',
            'estudiante' => 'crud',
            'inventario' => 'crud',
            'nota' => 'crud',
            'horario' => 'crud',
            'asistencia' => 'crud',
            'curso' => 'crud',
        ]);
        // id = 2
        $this->asignarPermisos('director', 2, [
            'usuario' => 'r',
            'personal' => 'crud',
            'estudiante' => 'crud',
            'nota' => 'r',
            'horario' => 'crud',
            'asistencia' => 'crud',
            'curso' => 'crud',
        ]);
        // id = 3
        $this->asignarPermisos('docente', 3, [
            'estudiante' => 'r',
            'nota' => 'crud',
            'horario' => 'r',
            'asistencia' => 'crud',
        ]);
        /* id = 4
        $this->asignarPermisos('secretaria', 4, [
            'usuario' => 'r',
            'personal' => 'crud',
            'estudiante' => 'crud',
            'inventario' => 'crud',
            'horario' => 'crud',
            'asistencia' => 'crud',
            'curso' => 'crud',
        ]);
        // id = 5
        $this->asignarPermisos('regente', 5, [
            'usuario' => 'r',
            'personal' => 'r',
            'estudiante' => 'ur',
            'nota' => 'r',
            'asistencia' => 'crud',
            'horario' => 'r',	
        ]);
        // id = 6
        $this->asignarPermisos('docente computacion', 6, [
            'estudiante' => 'r',
            'nota' => 'crud',
            'horario' => 'r',
            'asistencia' => 'crud',
        ]);
        // id = 7
        $this->asignarPermisos('trabajador social', 7, [
            'usuario' => 'r',
            'personal' => 'r',
            'estudiante' => 'r',
            'nota' => 'r',
            'curso' => 'r',
        ]);
        // id = 8
        $this->asignarPermisos('sin rol', 8, []);*/
    }
}
