<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAsistenciaDocentesTable extends Migration
{
    public function up()
    {
        Schema::create('asistencia_docentes', function (Blueprint $table) {
            $table->id();

            $table->time('hora_ingreso');
            $table->time('hora_salida')->nullable();
            $table->integer('minutos_atraso')->default(0);
            $table->integer('abandono')->nullable();

            $table->string('id_personal', 20);
            $table->foreign('id_personal')->references('ci')->on('personal')->onDelete('cascade');

            $table->date('fecha')->default(now());

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('asistencia_docentes');
    }
}