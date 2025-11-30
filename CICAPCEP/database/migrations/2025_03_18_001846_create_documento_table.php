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
        Schema::create('documento', function (Blueprint $table) {
            $table->id('id_documento');
            $table->string('origen'); // 'inscripcion' o 'evaluacion'
            $table->string('tipo_documento'); // certificado, carta, etc.
            $table->dateTime('ultima_descarga')->nullable(); // nullable hasta que se descargue
            $table->tinyInteger('estado')->default(0); // 0 = No descargado, 1 = Descargado
            // Relación con archivo
            $table->unsignedBigInteger('id_archivo');
            $table->foreign('id_archivo')->references('id_archivo')->on('archivo')->onDelete('cascade');
        
            // Relación polimórfica con inscripción o evaluación alumno
            $table->morphs('documentable');
        
            $table->timestamps();
        });     
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documento');
    }
};
