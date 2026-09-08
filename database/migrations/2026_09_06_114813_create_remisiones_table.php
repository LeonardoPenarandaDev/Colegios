<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('remisiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->cascadeOnDelete();
            $table->date('fecha');
            $table->text('motivo');
            $table->foreignId('remitido_por_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('atendida')->default(false);
            $table->date('fecha_atencion')->nullable();
            $table->text('observaciones_atencion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('remisiones');
    }
};
