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
        Schema::create('solicitud_cursos', function (Blueprint $table) {
            $table->id();

            // Relación con cursos.id_curso
            $table->unsignedBigInteger('curso_id');
            $table->foreign('curso_id')
                  ->references('id_curso')
                  ->on('cursos')
                  ->onDelete('cascade');

            // Relación con users.id (si usas otra clave primaria en users, avísame)
            $table->foreignId('estudiante_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->string('estado'); // pendiente, aceptado, rechazado
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitud_cursos');
    }
};
