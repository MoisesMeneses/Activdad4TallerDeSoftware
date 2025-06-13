<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMateriaPersonalTable extends Migration
{
    public function up()
    {
        Schema::create('materia_personal', function (Blueprint $table) {
            $table->id();
            
            $table->string('ci_personal', 20);
            $table->foreign('ci_personal')->references('ci')->on('personal')->onDelete('cascade');

            $table->unsignedBigInteger('id_materia');
            $table->foreign('id_materia')->references('id')->on('materias')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('materia_personal');
    }
}