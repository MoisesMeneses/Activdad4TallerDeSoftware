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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            $table->string('personal_ci', 20);
            $table->unsignedTinyInteger('rol_id');
            $table->rememberToken();
            $table->timestamps();
            $table->foreign('personal_ci')
                ->references('ci')
                ->on('personal')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreign('rol_id')
                ->references('id')
                ->on('roles')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->index(['personal_ci', 'rol_id'], 'idx_usuario_personal_rol');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
