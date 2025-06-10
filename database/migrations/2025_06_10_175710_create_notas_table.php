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
        Schema::create('notas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')
                ->constrained('estudiantes')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreignId('asignatura_id')
                ->constrained('asignacion_curso_materia')
                ->onUpdate('cascade');
            // Decimal de 0 a 100 con 2 decimales
            $table->decimal('puntaje', 5, 2)->nullable();
            $table->unsignedTinyInteger('trimestre');
            $table->string('comentario')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notas');
    }
};
