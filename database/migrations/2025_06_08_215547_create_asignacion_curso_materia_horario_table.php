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
        Schema::create('asignacion_curso_materia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curso_id')->constrained();
            $table->foreignId('materia_id')->constrained();
            $table->year('gestion')->default(now()->year);
        
            $table->string('docente_ci', 20)->nullable();
            $table->foreign('docente_ci')->references('ci')->on('personal')->onDelete('set null');
            //$table->unsignedTinyInteger('dia_semana')->nullable();
            //$table->time('hora_inicio')->nullable();
            //$table->time('hora_fin')->nullable();
            // curso_id y materia_id deben ser únicos juntos
            //$table->unique(['curso_id', 'materia_id'], 'curso_materia_horario_unique');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignacion_curso_materia');
    }
};
