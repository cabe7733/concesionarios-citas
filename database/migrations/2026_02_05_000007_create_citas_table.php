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
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('puesto_trabajo_id')->constrained('puestos_trabajo')->onDelete('restrict');
            $table->foreignId('vehiculo_id')->constrained('vehiculos')->onDelete('restrict');
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->integer('duracion_minutos');
            $table->enum('estado', ['programada', 'confirmada', 'atendida', 'cancelada'])->default('programada');
            $table->text('observaciones')->nullable();
            $table->text('motivo_cancelacion')->nullable();
            $table->timestamp('confirmada_at')->nullable();
            $table->timestamp('atendida_at')->nullable();
            $table->timestamp('cancelada_at')->nullable();
            $table->timestamps();

            // Índices para optimizar consultas de validación de solapamiento
            $table->index(['puesto_trabajo_id', 'fecha', 'hora_inicio', 'hora_fin']);
            $table->index(['fecha', 'estado']);
            $table->index('vehiculo_id');
            $table->index('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
