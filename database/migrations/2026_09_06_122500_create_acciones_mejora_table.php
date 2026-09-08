<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('acciones_mejora', function (Blueprint $table) {
            $table->id();
            $table->string('tipo')->default('Correctiva');
            $table->string('hallazgo');
            $table->text('descripcion');
            $table->string('responsable')->nullable();
            $table->date('fecha_compromiso')->nullable();
            $table->string('estado')->default('Abierta');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acciones_mejora');
    }
};
