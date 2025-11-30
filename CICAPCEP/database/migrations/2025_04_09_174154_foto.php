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
        // Esquema para la tabla foto_usuario
        Schema::create('foto', function (Blueprint $table) {
            $table->id('id_foto');
            $table->unsignedBigInteger('id_archivo');  // Referencia al archivo
            $table->morphs('fotoable');  // Relación polimórfica (fotoable_id y fotoable_type)
            $table->timestamps();
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foto');
    }
};
