<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hoja_vidas', function (Blueprint $table) {
            // Datos personales
            $table->string('codigo_docente')->nullable()->after('numero_documento');
            $table->string('lugar_expedicion')->nullable()->after('codigo_docente');
            $table->string('barrio')->nullable()->after('direccion');
            $table->string('celular')->nullable()->after('telefono');
            $table->string('tipo_sangre')->nullable()->after('celular');
            $table->string('email_institucional')->nullable()->after('tipo_sangre');
            $table->string('lugar_nacimiento')->nullable()->after('fecha_nacimiento');
            $table->string('genero')->nullable()->after('lugar_nacimiento');

            // Datos laborales
            $table->foreignId('sede_id')->nullable()->after('cargo')->constrained('sedes')->nullOnDelete();
            $table->string('decreto_nombramiento')->nullable()->after('sede_id');
            $table->string('decreto_traslado')->nullable()->after('decreto_nombramiento');
            $table->string('escalafon')->nullable()->after('decreto_traslado');
            $table->string('nivel_ensenanza')->nullable()->after('escalafon');
            $table->foreignId('area_id')->nullable()->after('nivel_ensenanza')->constrained('areas')->nullOnDelete();
            $table->foreignId('jornada_id')->nullable()->after('area_id')->constrained('jornadas')->nullOnDelete();
            $table->boolean('horario_extendido')->default(false)->after('jornada_id');
            $table->string('caracter')->nullable()->after('horario_extendido');
            $table->string('asignatura_principal')->nullable()->after('caracter');
            $table->string('horario_atencion')->nullable()->after('asignatura_principal');
            $table->string('turnos_disciplina')->nullable()->after('horario_atencion');
            $table->boolean('jefe_area')->default(false)->after('turnos_disciplina');
            $table->unsignedInteger('experiencia_laboral_anios')->nullable()->after('jefe_area');
            $table->string('tipo_vinculacion')->nullable()->after('experiencia_laboral_anios');
            $table->string('eps')->nullable()->after('tipo_vinculacion');

            // Datos académicos
            $table->json('datos_academicos')->nullable()->after('eps');
            $table->text('otros_estudios_formales')->nullable()->after('datos_academicos');
            $table->string('maximo_nivel_educativo')->nullable()->after('otros_estudios_formales');

            // Otros estudios
            $table->text('formacion')->nullable()->after('maximo_nivel_educativo');
            $table->text('capacitacion')->nullable()->after('formacion');
            $table->text('habilidades')->nullable()->after('capacitacion');

            // Entorno personal de aprendizaje
            $table->string('blog_url')->nullable()->after('habilidades');

            // Contactos de emergencia
            $table->string('contacto_emergencia_1_nombre')->nullable()->after('blog_url');
            $table->string('contacto_emergencia_1_celular')->nullable()->after('contacto_emergencia_1_nombre');
            $table->string('contacto_emergencia_2_nombre')->nullable()->after('contacto_emergencia_1_celular');
            $table->string('contacto_emergencia_2_celular')->nullable()->after('contacto_emergencia_2_nombre');

            // Permisos especiales de publicación en la página web institucional
            $table->boolean('permiso_galeria_fotos')->default(false)->after('contacto_emergencia_2_celular');
            $table->boolean('permiso_mensaje_principal')->default(false)->after('permiso_galeria_fotos');
            $table->boolean('permiso_imagenes_iniciales')->default(false)->after('permiso_mensaje_principal');
            $table->boolean('permiso_circulares')->default(false)->after('permiso_imagenes_iniciales');
            $table->boolean('permiso_licitaciones')->default(false)->after('permiso_circulares');
            $table->boolean('permiso_proyectos')->default(false)->after('permiso_licitaciones');
            $table->boolean('permiso_pei_sie')->default(false)->after('permiso_proyectos');
            $table->boolean('permiso_gobierno_escolar')->default(false)->after('permiso_pei_sie');
            $table->boolean('permiso_plan_aula_pdf')->default(false)->after('permiso_gobierno_escolar');
        });
    }

    public function down(): void
    {
        Schema::table('hoja_vidas', function (Blueprint $table) {
            $table->dropForeign(['sede_id']);
            $table->dropForeign(['area_id']);
            $table->dropForeign(['jornada_id']);

            $table->dropColumn([
                'codigo_docente', 'lugar_expedicion', 'barrio', 'celular', 'tipo_sangre',
                'email_institucional', 'lugar_nacimiento', 'genero',
                'sede_id', 'decreto_nombramiento', 'decreto_traslado', 'escalafon', 'nivel_ensenanza',
                'area_id', 'jornada_id', 'horario_extendido', 'caracter', 'asignatura_principal',
                'horario_atencion', 'turnos_disciplina', 'jefe_area', 'experiencia_laboral_anios',
                'tipo_vinculacion', 'eps',
                'datos_academicos', 'otros_estudios_formales', 'maximo_nivel_educativo',
                'formacion', 'capacitacion', 'habilidades',
                'blog_url',
                'contacto_emergencia_1_nombre', 'contacto_emergencia_1_celular',
                'contacto_emergencia_2_nombre', 'contacto_emergencia_2_celular',
                'permiso_galeria_fotos', 'permiso_mensaje_principal', 'permiso_imagenes_iniciales',
                'permiso_circulares', 'permiso_licitaciones', 'permiso_proyectos', 'permiso_pei_sie',
                'permiso_gobierno_escolar', 'permiso_plan_aula_pdf',
            ]);
        });
    }
};
