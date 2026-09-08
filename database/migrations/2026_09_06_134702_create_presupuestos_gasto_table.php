<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presupuestos_gasto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_gasto_id')->constrained('categorias_gasto')->cascadeOnDelete();
            $table->unsignedSmallInteger('anio');
            $table->decimal('valor_presupuestado', 12, 2);
            $table->timestamps();
            $table->unique(['categoria_gasto_id', 'anio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presupuestos_gasto');
    }
};
