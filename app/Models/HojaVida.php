<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HojaVida extends Model
{
    public const NIVELES_ACADEMICOS = [
        'primaria' => 'Primaria',
        'secundaria' => 'Secundaria',
        'pregrado' => 'Pregrado',
        'especializacion' => 'Especialización',
        'maestria' => 'Maestría',
        'doctorado' => 'Doctorado',
    ];

    public const PERMISOS_ESPECIALES = [
        'permiso_galeria_fotos' => 'Galería de fotos',
        'permiso_mensaje_principal' => 'Mensaje principal',
        'permiso_imagenes_iniciales' => 'Imágenes iniciales',
        'permiso_circulares' => 'Circulares',
        'permiso_licitaciones' => 'Licitaciones',
        'permiso_proyectos' => 'Proyectos',
        'permiso_pei_sie' => 'PEI - SIE',
        'permiso_gobierno_escolar' => 'Gobierno escolar',
        'permiso_plan_aula_pdf' => 'Plan de aula (PDF)',
    ];

    protected $fillable = [
        'user_id', 'tipo_documento', 'numero_documento', 'codigo_docente', 'lugar_expedicion',
        'fecha_nacimiento', 'lugar_nacimiento', 'genero',
        'direccion', 'barrio', 'telefono', 'celular', 'tipo_sangre', 'email_institucional',
        'profesion', 'cargo', 'fecha_ingreso', 'observaciones',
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
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function jornada()
    {
        return $this->belongsTo(Jornada::class);
    }

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'fecha_ingreso' => 'date',
            'horario_extendido' => 'boolean',
            'jefe_area' => 'boolean',
            'datos_academicos' => 'array',
            'permiso_galeria_fotos' => 'boolean',
            'permiso_mensaje_principal' => 'boolean',
            'permiso_imagenes_iniciales' => 'boolean',
            'permiso_circulares' => 'boolean',
            'permiso_licitaciones' => 'boolean',
            'permiso_proyectos' => 'boolean',
            'permiso_pei_sie' => 'boolean',
            'permiso_gobierno_escolar' => 'boolean',
            'permiso_plan_aula_pdf' => 'boolean',
        ];
    }
}
