<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('elecciones', function (Blueprint $table) {
            $table->id();
            $table->string('tipo');
            $table->unsignedSmallInteger('anio_lectivo');
            $table->string('estado')->default('Abierta');
            $table->timestamps();
            $table->unique(['tipo', 'anio_lectivo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('elecciones');
    }
};
