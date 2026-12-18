<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mensajería interna: un mensaje tiene un remitente y uno o varios destinatarios.
        Schema::create('mensajes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('remitente_id')->constrained('users')->cascadeOnDelete();
            // Conversación: null en el mensaje original; en las respuestas, el id del mensaje original.
            $table->foreignId('hilo_id')->nullable()->constrained('mensajes')->cascadeOnDelete();
            $table->string('asunto');
            $table->text('cuerpo');
            $table->string('adjunto_path')->nullable();
            $table->string('adjunto_nombre')->nullable();
            // "Eliminar" desde Enviados solo lo oculta para el remitente.
            $table->timestamp('remitente_eliminado_at')->nullable();
            $table->timestamps();

            $table->index(['remitente_id', 'created_at']);
        });

        Schema::create('mensaje_destinatarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mensaje_id')->constrained('mensajes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('leido_at')->nullable();
            // "Eliminar" desde la bandeja de entrada solo lo oculta para ese destinatario.
            $table->timestamp('eliminado_at')->nullable();
            $table->timestamps();

            $table->unique(['mensaje_id', 'user_id']);
            $table->index(['user_id', 'eliminado_at', 'leido_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensaje_destinatarios');
        Schema::dropIfExists('mensajes');
    }
};
