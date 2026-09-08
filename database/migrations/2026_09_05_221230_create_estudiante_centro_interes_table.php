<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estudiante_centro_interes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->cascadeOnDelete();
            $table->foreignId('centro_interes_id')->constrained('centros_interes')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['estudiante_id', 'centro_interes_id'], 'estudiante_centro_unico');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estudiante_centro_interes');
    }
};
