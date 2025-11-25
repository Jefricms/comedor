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
        // Crea la tabla 'beneficiarios'
        Schema::create('beneficiarios', function (Blueprint $table) {
            $table->id(); 

            // Información básica del beneficiario
            $table->string('nombre_completo', 150);
            $table->string('dni', 10)->unique();
            $table->integer('edad')->nullable();
            $table->string('direccion')->nullable();

            // Información sobre el apoyo
            $table->string('tipo_apoyo', 50)->default('Comedor');
            
            // Si es gratuito o medio/total pago
            $table->boolean('es_gratuito')->default(true);
            
            // Observaciones
            $table->text('observaciones')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beneficiarios');
    }
};