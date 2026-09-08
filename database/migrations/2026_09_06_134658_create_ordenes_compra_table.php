<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes_compra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proveedor_id')->constrained('proveedores');
            $table->foreignId('categoria_gasto_id')->constrained('categorias_gasto');
            $table->foreignId('requisicion_id')->nullable()->constrained('requisiciones')->nullOnDelete();
            $table->date('fecha');
            $table->text('descripcion');
            $table->decimal('valor', 12, 2);
            $table->string('estado')->default('Pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_compra');
    }
};
