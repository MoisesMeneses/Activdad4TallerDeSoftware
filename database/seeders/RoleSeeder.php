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
    private function asignarPermisos(string $nombreRol, array $permisos)
    {
        $rol = Role::firstOrCreate(['name' => $nombreRol]);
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
        $this->asignarPermisos('admin',[
            'usuario'=> 'crud',
            'personal' => 'crud',
            'estudiante' => 'crud',
            'inventario' => 'crud',
            'nota' => 'crud',
            'horario' => 'crud',
            'asistencia' => 'crud',
        ]);

        $this->asignarPermisos('director', [
            'usuario' => 'r',
            'personal' => 'crud',
            'estudiante' => 'crud',
            'nota' => 'r',
            'horario' => 'crud',
            'asistencia' => 'crud',
        ]);

        $this->asignarPermisos('docente', [
            'estudiante' => 'r',
            'nota' => 'crud',
            'horario' => 'r',
            'asistencia' => 'crud',
        ]);

        $this->asignarPermisos('secretaria', [
            'usuario' => 'r',
            'personal' => 'crud',
            'estudiante' => 'crud',
            'inventario' => 'crud',
            'horario' => 'crud',
            'asistencia' => 'crud',
        ]);

        $this->asignarPermisos('regente', [
            'usuario' => 'r',
            'personal' => 'r',
            'estudiante' => 'ur',
            'nota' => 'r',
            'asistencia' => 'crud',
        ]);
        $this->asignarPermisos('docente computacion', [
            'estudiante' => 'r',
            'nota' => 'crud',
            'horario' => 'r',
            'asistencia' => 'crud',
        ]);

        $this->asignarPermisos('trabajador social', [
            'usuario' => 'r',
            'personal' => 'r',
            'estudiante' => 'r',
            'nota' => 'r',
        ]);

    }
}
