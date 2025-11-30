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
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('mensaje');
            $table->enum('tipo_destinatario', ['profesor', 'estudiante', 'ambos']);
            $table->unsignedBigInteger('creado_por')->nullable(); // ID del usuario que creó la notificación
            $table->foreign('creado_por')->references('id')->on('users')->onDelete('set null');
            $table->timestamps(); // incluye created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};
