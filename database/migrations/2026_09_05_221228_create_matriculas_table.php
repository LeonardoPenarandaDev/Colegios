<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->cascadeOnDelete();
            $table->foreignId('grupo_id')->constrained('grupos')->cascadeOnDelete();
            $table->unsignedSmallInteger('anio_lectivo');
            $table->string('estado')->default('Activo');
            $table->date('fecha_matricula');
            $table->timestamps();

            $table->unique(['estudiante_id', 'anio_lectivo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
