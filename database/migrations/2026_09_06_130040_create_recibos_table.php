<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recibos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->cascadeOnDelete();
            $table->foreignId('concepto_cobro_id')->constrained('conceptos_cobro');
            $table->unsignedSmallInteger('anio_lectivo');
            $table->string('periodo_referencia')->nullable();
            $table->decimal('valor_base', 12, 2);
            $table->unsignedTinyInteger('descuento_porcentaje')->default(0);
            $table->decimal('valor_final', 12, 2);
            $table->date('fecha_emision');
            $table->date('fecha_vencimiento')->nullable();
            $table->string('estado')->default('Pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recibos');
    }
};
