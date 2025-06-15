<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotasTable extends Migration
{
    public function up()
    {
        Schema::create('notas', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('trimestre');
            $table->unsignedTinyInteger('puntaje')->default(0);

            $table->unsignedBigInteger('estudiante_id');
            $table->foreign('estudiante_id')->references('id')->on('estudiantes')->onDelete('cascade');

            //$table->unsignedBigInteger('asignatura_id');
            //$table->foreign('asignatura_id')->references('id')->on('asignacion_curso_materia')->onDelete('cascade');

            // Comentarios
            $table->string('comentarios', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notas');
    }
}