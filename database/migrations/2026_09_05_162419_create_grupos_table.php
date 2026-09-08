<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grupos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curso_id')->constrained('cursos')->cascadeOnDelete();
            $table->string('nombre');
            $table->foreignId('director_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('cupo_maximo')->nullable();
            $table->timestamps();

            $table->unique(['curso_id', 'nombre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grupos');
    }
};
