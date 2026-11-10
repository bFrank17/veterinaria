<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabla de mascotas: cada mascota pertenece a un propietario (users).
     */
    public function up(): void
    {
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nombre', 80);
            $table->string('especie', 30);
            $table->string('raza', 80)->nullable();
            $table->enum('sexo', ['macho', 'hembra']);
            $table->date('fecha_nacimiento');
            $table->decimal('peso', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
