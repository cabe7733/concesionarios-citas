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
        Schema::create('tecnicos', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo_documento', ['CC', 'CE', 'TI', 'PEP', 'NIT']);
            $table->string('numero_documento', 20);
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('especialidad', 100);
            $table->string('celular', 15);
            $table->string('email', 100);
            $table->boolean('disponible')->default(true);
            $table->timestamps();

            // Índices y constraints
            $table->unique('numero_documento');
            $table->index('disponible');
            $table->index('especialidad');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tecnicos');
    }
};
