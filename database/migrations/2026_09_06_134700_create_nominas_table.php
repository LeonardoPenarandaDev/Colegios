<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nominas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('mes');
            $table->unsignedSmallInteger('anio');
            $table->decimal('salario_base', 12, 2);
            $table->decimal('deducciones', 12, 2)->default(0);
            $table->string('estado')->default('Pendiente');
            $table->date('fecha_pago')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'mes', 'anio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nominas');
    }
};
