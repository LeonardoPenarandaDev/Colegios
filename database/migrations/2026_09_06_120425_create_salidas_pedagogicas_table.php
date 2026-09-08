<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salidas_pedagogicas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('destino');
            $table->foreignId('grupo_id')->constrained('grupos')->cascadeOnDelete();
            $table->foreignId('docente_responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('fecha');
            $table->string('estado')->default('Pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salidas_pedagogicas');
    }
};
