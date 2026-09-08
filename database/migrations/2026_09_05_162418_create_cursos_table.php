<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grado_id')->constrained('grados')->cascadeOnDelete();
            $table->foreignId('sede_id')->constrained('sedes')->cascadeOnDelete();
            $table->foreignId('jornada_id')->constrained('jornadas')->cascadeOnDelete();
            $table->unsignedSmallInteger('anio_lectivo');
            $table->timestamps();

            $table->unique(['grado_id', 'sede_id', 'jornada_id', 'anio_lectivo'], 'cursos_combinacion_unica');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};
