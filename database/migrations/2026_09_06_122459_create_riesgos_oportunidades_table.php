<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riesgos_oportunidades', function (Blueprint $table) {
            $table->id();
            $table->string('tipo')->default('Riesgo');
            $table->string('proceso');
            $table->text('descripcion');
            $table->string('impacto')->default('Medio');
            $table->string('probabilidad')->default('Media');
            $table->text('acciones_mitigacion')->nullable();
            $table->string('estado')->default('Abierto');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riesgos_oportunidades');
    }
};
