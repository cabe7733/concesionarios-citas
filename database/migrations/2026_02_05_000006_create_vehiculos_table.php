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
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('propietario_id')->constrained('propietarios')->onDelete('restrict');
            $table->string('placa', 10);
            $table->string('marca', 50);
            $table->string('linea_estilo', 100);
            $table->year('modelo_año');
            $table->timestamps();

            // Índices y constraints
            $table->unique('placa');
            $table->index('propietario_id');
            $table->index('placa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
