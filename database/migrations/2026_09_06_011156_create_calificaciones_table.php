<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matricula_id')->constrained('matriculas')->cascadeOnDelete();
            $table->foreignId('asignacion_id')->constrained('asignaciones')->cascadeOnDelete();
            $table->foreignId('periodo_id')->constrained('periodos')->cascadeOnDelete();
            $table->decimal('valor', 3, 1);
            $table->text('observacion')->nullable();
            $table->timestamps();

            $table->unique(['matricula_id', 'asignacion_id', 'periodo_id'], 'calificacion_unica');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calificaciones');
    }
};
