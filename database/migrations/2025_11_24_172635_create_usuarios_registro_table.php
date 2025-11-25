<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración (crea la tabla).
     */
    public function up(): void
    {
        // Crea la tabla 'usuarios_registro'
        Schema::create('usuarios_registro', function (Blueprint $table) {
            $table->id();
            
            $table->string('nombre_completo', 150);
            $table->string('email')->unique();
            $table->string('password'); // Almacenará el hash de la contraseña
            $table->string('codigo_autorizacion', 50)->unique()->nullable(); // Código para validar el registro
            
            $table->timestamps();
        });
    }

    /**
     * Revierte la migración (elimina la tabla).
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios_registro');
    }
};