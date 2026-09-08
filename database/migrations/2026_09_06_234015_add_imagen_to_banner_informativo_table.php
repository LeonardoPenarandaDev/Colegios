<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banner_informativo', function (Blueprint $table) {
            $table->string('imagen_path')->nullable()->after('mensaje');
            $table->string('enlace')->nullable()->after('imagen_path');
        });
    }

    public function down(): void
    {
        Schema::table('banner_informativo', function (Blueprint $table) {
            $table->dropColumn(['imagen_path', 'enlace']);
        });
    }
};
