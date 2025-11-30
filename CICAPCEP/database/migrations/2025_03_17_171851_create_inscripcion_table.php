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
        Schema::create('inscripcion', function (Blueprint $table) {
            $table->id('id_inscripcion');
            $table->unsignedBigInteger('id_estudiante');
            $table->unsignedBigInteger('id_profesor');
            $table->unsignedBigInteger('id_edicion_curso');
            $table->timestamps();
            $table->foreign('id_estudiante')->references('id_estudiante')->on('estudiante')->onDelete('cascade');
            $table->foreign('id_profesor')->references('id_profesor')->on('profesor')->onDelete('cascade');
            $table->foreign('id_edicion_curso')->references('id_edicion_curso')->on('edicion_curso')->onDelete('cascade');
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscripcion');
    }
};
