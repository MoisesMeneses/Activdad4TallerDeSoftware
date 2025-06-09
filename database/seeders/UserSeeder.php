<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Creamos un usuario administrador
        $user = User::create([
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678'), 
            'personal_ci' => '00000000',
        ]);

        $user->assignRole('admin');

        // Creamos un usuario director
        $user = User::create([
            'email' => 'director@gmail.com',
            'password' => bcrypt('12345678'),
            'personal_ci' => '00000001',
        ]);

        $user->assignRole('director');

        // Creamos un usuario docente
        $user = User::create([
            'email' => 'docente@gmail.com',
            'password' => bcrypt('12345678'),
            'personal_ci' => '00000002',
        ]);

        $user->assignRole('docente');
    }
}
