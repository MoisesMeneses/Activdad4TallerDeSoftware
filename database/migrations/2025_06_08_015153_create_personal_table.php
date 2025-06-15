<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('personal', function (Blueprint $table) {
            $table->string('ci',20)->primary();
            $table->string('nombres', 100);
            $table->string('apell_paterno', 50)->nullable();
            $table->string('apell_materno', 50)->nullable();
            $table->unsignedSmallInteger('carga_horaria')->default(0);
            // Horarios libres
            $table->unsignedBigInteger('rol_id')->default(8);// por defecto sin rol
            $table->foreign('rol_id')->references('id')->on('roles');

            $table->json('horarios_libres')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal');
    }
};
