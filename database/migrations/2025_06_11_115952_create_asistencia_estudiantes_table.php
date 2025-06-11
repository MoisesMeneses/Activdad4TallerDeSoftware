<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
    {
        Schema::create('asistencia_estudiantes', function (Blueprint $table) {
            $table->id(); // Clave primaria id_asistencia
            $table->unsignedBigInteger('id_estudiante'); // Relación con estudiantes
            $table->foreign('id_estudiante')->references('id')->on('estudiantes')->onDelete('cascade'); 

            $table->date('fecha')->default(now()); // Fecha automática
            $table->time('hora_ingreso')->default(now()->format('H:i:s')); // Hora automática

            $table->enum('estado', ['Presente', 'Falta', 'Atraso', 'Permiso'])->default('Presente'); // Estado de asistencia
            $table->boolean('uniforme')->default(true); // Si vino con uniforme o no

            $table->string('motivo')->nullable(); // Motivo (opcional)
            $table->string('observacion')->nullable(); // Observación (opcional)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencia_estudiantes');
    }
};
