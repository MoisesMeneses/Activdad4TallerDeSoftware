<?php

use App\Models\Personal;
use App\Providers\RouteServiceProvider;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

beforeEach(function () {
    $this->seed([
        \Database\Seeders\RoleSeeder::class,
    ]);
});
test('new users can register', function () {
    // Creando personal

    $response = $this->post('/register', [
        'personal_ci' => Personal::factory()->create()->ci,
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'rol_id'=> 1
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(RouteServiceProvider::HOME);
});
