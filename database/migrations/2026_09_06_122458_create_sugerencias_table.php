<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sugerencias', function (Blueprint $table) {
            $table->id();
            $table->string('tipo')->default('Sugerencia');
            $table->string('nombre_sugerente')->nullable();
            $table->date('fecha');
            $table->text('descripcion');
            $table->string('estado')->default('Pendiente');
            $table->text('respuesta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sugerencias');
    }
};
