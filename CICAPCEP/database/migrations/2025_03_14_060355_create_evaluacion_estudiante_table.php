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
        Schema::create('evaluacion_estudiante', function (Blueprint $table) {
            $table->id('id_evaluacion_estudiante');
            $table->unsignedBigInteger('id_estudiante');
            $table->unsignedBigInteger('id_profesor');
            $table->unsignedBigInteger('id_evaluacion');
            $table->date('fecha_realizada');
            $table->timestamps();
            $table->foreign('id_estudiante')->references('id_estudiante')->on('estudiante')->onDelete('cascade');
            $table->foreign('id_profesor')->references('id_profesor')->on('profesor')->onDelete('cascade');
            $table->foreign('id_evaluacion')->references('id_evaluacion')->on('evaluacion')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluacion_estudiante');
    }
};
