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
        Schema::create('talleres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sede_id')->constrained('sedes')->onDelete('cascade');
            $table->string('nombre', 100);
            $table->string('direccion', 255);
            $table->char('centro_costo', 3); // Exactamente 3 dígitos
            $table->boolean('activo')->default(true);
            $table->timestamps();

            // Índices y constraints
            $table->unique('centro_costo');
            $table->index('sede_id');
            $table->index('activo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('talleres');
    }
};
