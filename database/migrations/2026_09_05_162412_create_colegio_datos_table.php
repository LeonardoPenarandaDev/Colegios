<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('colegio_datos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('resolucion')->nullable();
            $table->string('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->string('correo')->nullable();
            $table->string('sitio_web')->nullable();
            $table->unsignedSmallInteger('anio_lectivo_actual');
            $table->string('logo_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('colegio_datos');
    }
};
