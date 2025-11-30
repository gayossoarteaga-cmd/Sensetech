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
        Schema::create('edicion_curso', function (Blueprint $table) {
            $table->id('id_edicion_curso');
            $table->integer('numero_edicion');
            $table->unsignedBigInteger('id_curso');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->timestamps();
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('edicion_curso');
    }
};
