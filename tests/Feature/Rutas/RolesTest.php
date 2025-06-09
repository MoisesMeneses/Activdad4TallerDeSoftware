<?php

describe('RutasRol',function () {
    beforeEach(function () {
        $this->seed([
            \Database\Seeders\RoleSeeder::class,
        ]);
    });

    test('verificar rutas exclusivas de administrador+autenticado', function () {
        $user = \App\Models\User::factory()->create();
        $user->assignRole('admin');

        $response = $this->actingAs($user)->get(route('admin.health'));
        expect($response->status())->toBe(200);

        $response = $this->actingAs($user)->get(route('director.health'));
        expect($response->status())->toBe(403);

        $response = $this->actingAs($user)->get(route('docente.health'));
        expect($response->status())->toBe(403);

    });

    test('verificar rutas exclusivas de director+autenticado', function () {
        $user = \App\Models\User::factory()->create();
        $user->assignRole('director');

        $response = $this->actingAs($user)->get(route('admin.health'));
        expect($response->status())->toBe(403);

        $response = $this->actingAs($user)->get(route('director.health'));
        expect($response->status())->toBe(200);

        $response = $this->actingAs($user)->get(route('docente.health'));
        expect($response->status())->toBe(403);
    });

    test('verificar rutas exclusivas de docente+autenticado', function () {
        $user = \App\Models\User::factory()->create();
        $user->assignRole('docente');

        $response = $this->actingAs($user)->get(route('admin.health'));
        expect($response->status())->toBe(403);

        $response = $this->actingAs($user)->get(route('director.health'));
        expect($response->status())->toBe(403);

        $response = $this->actingAs($user)->get(route('docente.health'));
        expect($response->status())->toBe(200);
    });
});