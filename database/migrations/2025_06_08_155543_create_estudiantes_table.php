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
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id();
            $table->string('ci',20)->nullable();
            $table->string('nombres', 100);
            $table->string('apell_paterno', 50)->nullable();
            $table->string('apell_materno', 50)->nullable();
            $table->string('nombre_tutor', 100)->nullable();
            $table->string('telefono_tutor', 20)->nullable();
            $table->integer('num_atrasos')->default(0); // Contador de atrasos por estudiante
            $table->unsignedBigInteger('curso_id');
            $table->timestamps();

            $table->foreign('curso_id')->references('id')->on('cursos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
