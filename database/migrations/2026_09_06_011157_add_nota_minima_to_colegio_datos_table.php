<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('colegio_datos', function (Blueprint $table) {
            $table->decimal('nota_minima_aprobacion', 3, 1)->default(3.0)->after('anio_lectivo_actual');
        });
    }

    public function down(): void
    {
        Schema::table('colegio_datos', function (Blueprint $table) {
            $table->dropColumn('nota_minima_aprobacion');
        });
    }
};
