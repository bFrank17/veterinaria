<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacunaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mascota_id')->constrained('mascotas')->cascadeOnDelete();
            $table->foreignId('veterinario_id')->constrained('users');
            $table->enum('tipo', ['vacuna', 'desparasitacion']);
            $table->string('producto', 120);
            $table->date('fecha_aplicacion');
            $table->date('proxima_dosis')->nullable();
            $table->string('observaciones', 255)->nullable();
            $table->timestamp('recordatorio_enviado_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacunaciones');
    }
};
