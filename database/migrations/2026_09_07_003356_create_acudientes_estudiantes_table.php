<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('acudientes_estudiantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('acudiente_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->cascadeOnDelete();
            $table->string('parentesco')->nullable();
            $table->timestamps();
            $table->unique(['acudiente_user_id', 'estudiante_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acudientes_estudiantes');
    }
};
