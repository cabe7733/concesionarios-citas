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
        Schema::create('puestos_trabajo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('taller_id')->constrained('talleres')->onDelete('cascade');
            $table->foreignId('tecnico_id')->nullable()->constrained('tecnicos')->onDelete('set null');
            $table->string('numero_puesto', 20);
            $table->string('area_especialidad', 100);
            $table->boolean('activo')->default(true);
            $table->timestamps();

            // Índices y constraints
            $table->unique(['taller_id', 'numero_puesto']);
            $table->index('taller_id');
            $table->index('tecnico_id');
            $table->index('activo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('puestos_trabajo');
    }
};
