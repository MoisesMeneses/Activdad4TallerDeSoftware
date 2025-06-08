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
        Schema::create('horario_personal', function (Blueprint $table) {
            $table->id();
            $table->string('personal_ci', 20);
            $table->unsignedTinyInteger('dia_semana'); // 0: lunes, 1: martes, ..., 6: domingo
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->boolean('libre')->default(false);
            $table->timestamps();

            $table->foreign('personal_ci')->references('ci')->on('personal')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            
            $table->unique(['personal_ci', 'dia_semana', 'hora_inicio', 'hora_fin'], 'unique_horario_personal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horario_personal');
    }
};
