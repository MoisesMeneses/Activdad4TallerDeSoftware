<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 

class InventarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('inventario')->insert([
            ['nombre' => 'Mesa de Aula', 'proveedor' => 'Junta de Padres', 'cantidad' => 36, 'descripcion' => 'Buen estado', 'ambiente_id' => 1],
            ['nombre' => 'Silla de Aula', 'proveedor' => 'Junta de Padres', 'cantidad' => 36, 'descripcion' => 'Estado regular', 'ambiente_id' => 1],
            ['nombre' => 'Pizarra Blanca', 'proveedor' => 'Alcaldía', 'cantidad' => 1, 'descripcion' => 'Buen estado', 'ambiente_id' => 1],
            ['nombre' => 'Marcadores', 'proveedor' => 'Alcaldía', 'cantidad' => 6, 'descripcion' => 'Buen estado', 'ambiente_id' => 1],

            ['nombre' => 'Mesa de Aula', 'proveedor' => 'Junta de Padres', 'cantidad' => 36, 'descripcion' => 'Estado regular', 'ambiente_id' => 2],
            ['nombre' => 'Silla de Aula', 'proveedor' => 'Junta de Padres', 'cantidad' => 36, 'descripcion' => 'Buen estado', 'ambiente_id' => 2],
            ['nombre' => 'Pizarra Blanca', 'proveedor' => 'Alcaldía', 'cantidad' => 1, 'descripcion' => 'Estado regular', 'ambiente_id' => 2],
            ['nombre' => 'Marcadores', 'proveedor' => 'Alcaldía', 'cantidad' => 6, 'descripcion' => 'Buen estado', 'ambiente_id' => 2],

            ['nombre' => 'Mesa de Aula', 'proveedor' => 'Junta de Padres', 'cantidad' => 36, 'descripcion' => 'Mal estado', 'ambiente_id' => 3],
            ['nombre' => 'Silla de Aula', 'proveedor' => 'Junta de Padres', 'cantidad' => 36, 'descripcion' => 'Estado regular', 'ambiente_id' => 3],
            ['nombre' => 'Pizarra Blanca', 'proveedor' => 'Alcaldía', 'cantidad' => 1, 'descripcion' => 'Estado regular', 'ambiente_id' => 3],
            ['nombre' => 'Marcadores', 'proveedor' => 'Alcaldía', 'cantidad' => 6, 'descripcion' => 'Estado regular', 'ambiente_id' => 3],

            ['nombre' => 'Microscopio', 'proveedor' => 'Alcaldía', 'cantidad' => 8, 'descripcion' => 'Buen estado', 'ambiente_id' => 11],
            ['nombre' => 'Tubo de Ensayo', 'proveedor' => 'Alcaldía', 'cantidad' => 100, 'descripcion' => 'Estado regular', 'ambiente_id' => 11],
            ['nombre' => 'Mechero de Bunsen', 'proveedor' => 'Alcaldía', 'cantidad' => 8, 'descripcion' => 'Mal estado', 'ambiente_id' => 11],
            ['nombre' => 'Reactivos Químicos', 'proveedor' => 'Alcaldía', 'cantidad' => 30, 'descripcion' => 'Estado regular', 'ambiente_id' => 11],
            ['nombre' => 'Gafas de Protección', 'proveedor' => 'Alcaldía', 'cantidad' => 10, 'descripcion' => 'Buen estado', 'ambiente_id' => 11],

            ['nombre' => 'Computadora de Escritorio', 'proveedor' => 'Alcaldía', 'cantidad' => 20, 'descripcion' => 'Buen estado', 'ambiente_id' => 12],
            ['nombre' => 'Teclado y Mouse', 'proveedor' => 'Alcaldía', 'cantidad' => 20, 'descripcion' => 'Estado regular', 'ambiente_id' => 12],
            ['nombre' => 'Proyector Digital', 'proveedor' => 'Alcaldía', 'cantidad' => 1, 'descripcion' => 'Buen estado', 'ambiente_id' => 12],
            ['nombre' => 'Impresora', 'proveedor' => 'Alcaldía', 'cantidad' => 1, 'descripcion' => 'Estado regular', 'ambiente_id' => 12],
            ['nombre' => 'Switch de Red', 'proveedor' => 'Alcaldía', 'cantidad' => 1, 'descripcion' => 'Buen estado', 'ambiente_id' => 12],
            ['nombre' => 'Regulador de Voltaje', 'proveedor' => 'Alcaldía', 'cantidad' => 5, 'descripcion' => 'Estado regular', 'ambiente_id' => 12],

        ]);

    }
}
