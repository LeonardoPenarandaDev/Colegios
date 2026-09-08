<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('estudiantes', function (Blueprint $table) {
            $table->date('fecha_expedicion_documento')->nullable()->after('numero_documento');
            $table->string('email')->nullable()->after('telefono');

            $table->string('pais_nacimiento')->default('Colombia')->after('fecha_nacimiento');
            $table->string('departamento_nacimiento')->nullable()->after('pais_nacimiento');
            $table->string('municipio_nacimiento')->nullable()->after('departamento_nacimiento');

            $table->string('zona_residencia')->nullable()->after('direccion');
            $table->string('departamento_residencia')->nullable()->after('zona_residencia');
            $table->string('municipio_residencia')->nullable()->after('departamento_residencia');
            $table->string('estrato')->nullable()->after('municipio_residencia');

            $table->string('tipo_sangre')->nullable()->after('estrato');
            $table->string('regimen_salud')->nullable()->after('tipo_sangre');
            $table->string('eps')->nullable()->after('regimen_salud');
            $table->string('sisben_nivel')->nullable()->after('eps');

            $table->string('discapacidad')->default('Ninguna')->after('sisben_nivel');
            $table->string('discapacidad_otra')->nullable()->after('discapacidad');
            $table->string('talento_excepcional')->default('Ninguno')->after('discapacidad_otra');
            $table->string('etnia')->default('Ninguna')->after('talento_excepcional');
            $table->string('nombre_comunidad_etnica')->nullable()->after('etnia');
            $table->boolean('victima_conflicto')->default(false)->after('nombre_comunidad_etnica');

            $table->boolean('transporte_escolar')->default(false)->after('victima_conflicto');
            $table->boolean('restaurante_escolar')->default(false)->after('transporte_escolar');
            $table->boolean('internado')->default(false)->after('restaurante_escolar');
            $table->boolean('repitente')->default(false)->after('internado');
            $table->string('institucion_procedencia')->nullable()->after('repitente');
            $table->string('con_quien_vive')->nullable()->after('institucion_procedencia');
        });
    }

    public function down(): void
    {
        Schema::table('estudiantes', function (Blueprint $table) {
            $table->dropColumn([
                'fecha_expedicion_documento', 'email',
                'pais_nacimiento', 'departamento_nacimiento', 'municipio_nacimiento',
                'zona_residencia', 'departamento_residencia', 'municipio_residencia', 'estrato',
                'tipo_sangre', 'regimen_salud', 'eps', 'sisben_nivel',
                'discapacidad', 'discapacidad_otra', 'talento_excepcional', 'etnia',
                'nombre_comunidad_etnica', 'victima_conflicto',
                'transporte_escolar', 'restaurante_escolar', 'internado', 'repitente',
                'institucion_procedencia', 'con_quien_vive',
            ]);
        });
    }
};
