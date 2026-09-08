<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_estudios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grado_id')->constrained('grados')->cascadeOnDelete();
            $table->foreignId('area_id')->constrained('areas')->cascadeOnDelete();
            $table->unsignedTinyInteger('intensidad_horaria');
            $table->timestamps();

            $table->unique(['grado_id', 'area_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_estudios');
    }
};
