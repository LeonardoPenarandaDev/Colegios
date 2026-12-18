<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Area;
use App\Models\Asignacion;
use App\Models\BoletinObservacion;
use App\Models\Calificacion;
use App\Models\ColegioDato;
use App\Models\Curso;
use App\Models\Desempeno;
use App\Models\Disciplina;
use App\Models\Estudiante;
use App\Models\Grado;
use App\Models\Grupo;
use App\Models\InasistenciaEstudiante;
use App\Models\Jornada;
use App\Models\Matricula;
use App\Models\Periodo;
use App\Models\PlanEstudio;
use App\Models\Sede;
use App\Models\User;
use App\Support\EscalaValoracion;
use App\Support\GeneradorBoletin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoletinesTest extends TestCase
{
    use RefreshDatabase;

    private Grupo $grupo;

    private Periodo $p1;

    private Periodo $p2;

    private Periodo $p3;

    private Area $mate;

    private Area $ingles;

    private User $director;

    private User $docenteMate;

    /** @var array<string, Matricula> */
    private array $mat = [];

    protected function setUp(): void
    {
        parent::setUp();

        ColegioDato::actual()->update(['nombre' => 'Colegio de Prueba', 'nota_minima_aprobacion' => 3.0]);

        $grado = Grado::create(['nombre' => 'Sexto', 'nivel' => 'Secundaria']);
        $curso = Curso::create([
            'grado_id' => $grado->id,
            'sede_id' => Sede::create(['nombre' => 'Principal'])->id,
            'jornada_id' => Jornada::create(['nombre' => 'Mañana'])->id,
            'anio_lectivo' => 2026,
        ]);

        $this->director = $this->usuario(UserRole::Docente);
        $this->docenteMate = $this->usuario(UserRole::Docente);
        $this->grupo = Grupo::create(['curso_id' => $curso->id, 'nombre' => '601', 'director_id' => $this->director->id]);

        $this->mate = Area::create(['nombre' => 'Matemáticas']);
        $this->ingles = Area::create(['nombre' => 'Inglés']);
        PlanEstudio::create(['grado_id' => $grado->id, 'area_id' => $this->mate->id, 'intensidad_horaria' => 5]);

        $asigMate = Asignacion::create(['grupo_id' => $this->grupo->id, 'area_id' => $this->mate->id, 'docente_id' => $this->docenteMate->id]);
        $asigIngles = Asignacion::create(['grupo_id' => $this->grupo->id, 'area_id' => $this->ingles->id, 'docente_id' => $this->director->id]);

        $this->p1 = Periodo::create(['nombre' => 'Periodo 1', 'anio_lectivo' => 2026, 'orden' => 1, 'boletin_habilitado' => true, 'fecha_inicio' => '2026-02-01', 'fecha_fin' => '2026-04-30']);
        $this->p2 = Periodo::create(['nombre' => 'Periodo 2', 'anio_lectivo' => 2026, 'orden' => 2, 'boletin_habilitado' => true, 'fecha_inicio' => '2026-05-01', 'fecha_fin' => '2026-08-31']);
        $this->p3 = Periodo::create(['nombre' => 'Periodo 3', 'anio_lectivo' => 2026, 'orden' => 3, 'boletin_habilitado' => false]);

        foreach (['ana' => ['Ana', 'Zapata'], 'beto' => ['Beto', 'Arias'], 'caro' => ['Carolina', 'Mora']] as $clave => [$nombres, $apellidos]) {
            $estudiante = Estudiante::create(['tipo_documento' => 'TI', 'numero_documento' => fake()->unique()->numerify('10########'), 'nombres' => $nombres, 'apellidos' => $apellidos]);
            $this->mat[$clave] = Matricula::create(['estudiante_id' => $estudiante->id, 'grupo_id' => $this->grupo->id, 'anio_lectivo' => 2026, 'estado' => 'Activo', 'fecha_matricula' => '2026-01-20']);
        }

        // Retirada: no debe salir en el boletín ni contar para el puesto.
        $retirada = Estudiante::create(['tipo_documento' => 'TI', 'numero_documento' => '99999999', 'nombres' => 'Rita', 'apellidos' => 'Retirada']);
        Matricula::create(['estudiante_id' => $retirada->id, 'grupo_id' => $this->grupo->id, 'anio_lectivo' => 2026, 'estado' => 'Retirado', 'fecha_matricula' => '2026-01-20']);

        $notas = [
            // [mate P1, mate P2, inglés P1, inglés P2]
            'ana' => [4.0, 4.8, 4.0, 4.4],
            'beto' => [3.0, 3.2, 3.5, 2.5],
            'caro' => [4.5, 4.0, 5.0, null],
        ];
        foreach ($notas as $clave => [$m1, $m2, $i1, $i2]) {
            foreach ([[$asigMate, $this->p1, $m1], [$asigMate, $this->p2, $m2], [$asigIngles, $this->p1, $i1], [$asigIngles, $this->p2, $i2]] as [$asig, $periodo, $valor]) {
                if ($valor !== null) {
                    Calificacion::create(['matricula_id' => $this->mat[$clave]->id, 'asignacion_id' => $asig->id, 'periodo_id' => $periodo->id, 'valor' => $valor, 'observacion' => $clave === 'beto' && $asig->is($asigIngles) && $periodo->is($this->p2) ? 'Debe presentar plan de mejoramiento.' : null]);
                }
            }
        }

        Desempeno::create(['area_id' => $this->mate->id, 'grado_id' => $grado->id, 'periodo_id' => $this->p2->id, 'nivel' => 'Superior', 'descripcion' => 'Resuelve problemas con números enteros.']);
        Desempeno::create(['area_id' => $this->mate->id, 'grado_id' => $grado->id, 'periodo_id' => $this->p2->id, 'nivel' => 'Básico', 'descripcion' => 'Resuelve con ayuda operaciones básicas.']);

        $beto = $this->mat['beto']->estudiante_id;
        InasistenciaEstudiante::create(['estudiante_id' => $beto, 'fecha' => '2026-05-10', 'justificada' => true]);
        InasistenciaEstudiante::create(['estudiante_id' => $beto, 'fecha' => '2026-06-10', 'justificada' => false]);
        InasistenciaEstudiante::create(['estudiante_id' => $beto, 'fecha' => '2026-03-10', 'justificada' => false]); // otro período
        Disciplina::create(['estudiante_id' => $beto, 'fecha' => '2026-06-15', 'tipo_falta' => 'Leve', 'descripcion' => 'Detalle privado del observador']);

        BoletinObservacion::create(['matricula_id' => $this->mat['ana']->id, 'periodo_id' => $this->p2->id, 'nota_comportamiento' => 4.7, 'observacion' => 'Excelente período.']);
    }

    private function usuario(UserRole $rol): User
    {
        return User::factory()->create(['role' => $rol, 'active' => true, 'username' => fake()->unique()->numerify('########')]);
    }

    private function boletinDe(string $clave, ?Periodo $periodo = null): array
    {
        return (new GeneradorBoletin($this->grupo, $periodo ?? $this->p2))
            ->boletines($this->mat[$clave]->estudiante_id)
            ->sole();
    }

    public function test_la_escala_usa_la_nota_minima_del_colegio(): void
    {
        $escala = new EscalaValoracion(3.0);

        $this->assertSame('Superior', $escala->nivel(4.6));
        $this->assertSame('Alto', $escala->nivel(4.5));
        $this->assertSame('Básico', $escala->nivel(3.0));
        $this->assertSame('Bajo', $escala->nivel(2.9));
        $this->assertNull($escala->nivel(null));
        $this->assertSame('3.0 – 3.9', $escala->rangos()['Básico']);
        $this->assertSame('Básico', (new EscalaValoracion(3.5))->nivel(3.5));
        $this->assertSame('Bajo', (new EscalaValoracion(3.5))->nivel(3.4));
    }

    public function test_arma_notas_acumulado_desempenos_y_observaciones_del_periodo(): void
    {
        $b = $this->boletinDe('ana');
        $mate = $b['areas']->firstWhere('nombre', 'Matemáticas');

        $this->assertSame([$this->p1->id => 4.0, $this->p2->id => 4.8, $this->p3->id => null], $mate['notas']->all());
        $this->assertSame(4.8, $mate['actual']);
        $this->assertSame(4.4, $mate['acumulado']);
        $this->assertSame('Superior', $mate['nivel']);
        $this->assertSame(5, $mate['intensidad']);
        $this->assertSame(['Resuelve problemas con números enteros.'], $mate['desempenos']->all());

        $this->assertSame(4.7, $b['comportamiento']['actual']);
        $this->assertSame('Excelente período.', $b['observacion']);
        $this->assertTrue($b['areas_en_bajo']->isEmpty());
    }

    public function test_asistencia_y_comportamiento_se_limitan_a_las_fechas_del_periodo(): void
    {
        $b = $this->boletinDe('beto');

        $this->assertSame(['fallas' => 2, 'justificadas' => 1, 'sin_justificar' => 1, 'retardos' => 0], $b['asistencia']);
        $this->assertSame(['Inglés'], $b['areas_en_bajo']->pluck('nombre')->all());
        $this->assertSame('Debe presentar plan de mejoramiento.', $b['areas']->firstWhere('nombre', 'Inglés')['observacion']);

        $anotaciones = $b['comportamiento']['desempenos']->implode(' ');
        $this->assertStringContainsString('1 leve', $anotaciones);
        $this->assertStringNotContainsString('Detalle privado', $anotaciones);
    }

    public function test_puesto_y_promedios_se_calculan_contra_el_grupo_activo(): void
    {
        // P2: Ana (4.8+4.4)/2 = 4.6, Beto (3.2+2.5)/2 = 2.85, Caro solo mate = 4.0
        $porPeriodo = fn (string $clave) => $this->boletinDe($clave)['estadisticas']->firstWhere('periodo.id', $this->p2->id);

        $this->assertSame(4.6, $porPeriodo('ana')['promedio']);
        $this->assertSame(1, $porPeriodo('ana')['puesto']);
        $this->assertSame(3, $porPeriodo('ana')['total']);
        $this->assertSame(2, $porPeriodo('caro')['puesto']);
        $this->assertSame(3, $porPeriodo('beto')['puesto']);
        $this->assertSame(round((4.6 + 2.85 + 4.0) / 3, 2), $porPeriodo('ana')['promedio_grupo']);

        $p3 = $this->boletinDe('ana')['estadisticas']->firstWhere('periodo.id', $this->p3->id);
        $this->assertNull($p3['promedio']);
        $this->assertNull($p3['puesto']);
    }

    public function test_los_estudiantes_salen_ordenados_por_apellido_sin_retirados(): void
    {
        $nombres = (new GeneradorBoletin($this->grupo, $this->p2))->boletines()->map(fn ($b) => $b['estudiante']->apellidos)->all();

        $this->assertSame(['Arias', 'Mora', 'Zapata'], $nombres);
    }

    public function test_el_ultimo_periodo_usa_la_definitiva(): void
    {
        $this->p3->delete();
        $generador = new GeneradorBoletin($this->grupo, $this->p2);

        $this->assertTrue($generador->esUltimoPeriodo);
        $beto = $generador->boletines($this->mat['beto']->estudiante_id)->sole();
        // Inglés: (3.5 + 2.5) / 2 = 3.0 → aprueba en la definitiva aunque perdió el período.
        $this->assertTrue($beto['areas_en_bajo']->isEmpty());
    }

    public function test_reporta_notas_y_desempenos_faltantes(): void
    {
        $generador = new GeneradorBoletin($this->grupo, $this->p2);

        $this->assertSame([['area' => 'Inglés', 'docente' => $this->director->name, 'faltan' => 1]], $generador->notasFaltantes()->all());
        $this->assertSame(['Inglés'], $generador->areasSinDesempenos()->all());
    }

    public function test_directivo_descarga_el_pdf_del_grupo_y_de_un_estudiante(): void
    {
        $directivo = $this->usuario(UserRole::Directivo);
        $params = ['grupo' => $this->grupo->id, 'periodo' => $this->p2->id];

        $this->actingAs($directivo)->get(route('academico.calificaciones.boletines.index', ['generar'] + $params))
            ->assertOk()
            ->assertSee('Descargar PDF del grupo')
            ->assertSee('faltan 1');

        $respuesta = $this->actingAs($directivo)->get(route('academico.calificaciones.boletines.pdf', $params));
        $respuesta->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $respuesta->getContent());
        $this->assertStringContainsString('boletines-sexto-601-periodo-2-2026.pdf', $respuesta->headers->get('content-disposition'));

        $this->actingAs($directivo)->get(route('academico.calificaciones.boletines.pdf', $params + ['estudiante' => $this->mat['ana']->estudiante_id]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_no_genera_si_el_periodo_no_esta_habilitado(): void
    {
        $this->actingAs($this->usuario(UserRole::Directivo))
            ->get(route('academico.calificaciones.boletines.pdf', ['grupo' => $this->grupo->id, 'periodo' => $this->p3->id]))
            ->assertForbidden();
    }

    public function test_estudiante_y_acudiente_no_acceden_al_boletin_oficial(): void
    {
        $params = ['grupo' => $this->grupo->id, 'periodo' => $this->p2->id];

        foreach ([UserRole::Estudiante, UserRole::Acudiente] as $rol) {
            $usuario = $this->usuario($rol);
            $this->actingAs($usuario)->get(route('academico.calificaciones.boletines.pdf', $params))->assertForbidden();
            $this->actingAs($usuario)->get(route('academico.calificaciones.boletines.observaciones', $params))->assertForbidden();
        }
    }

    public function test_docente_solo_descarga_boletines_individuales_de_sus_grupos(): void
    {
        $params = ['grupo' => $this->grupo->id, 'periodo' => $this->p2->id];
        $individual = $params + ['estudiante' => $this->mat['ana']->estudiante_id];

        $this->actingAs($this->docenteMate)->get(route('academico.calificaciones.boletines.pdf', $params))->assertForbidden();
        $this->actingAs($this->docenteMate)->get(route('academico.calificaciones.boletines.pdf', $individual))->assertOk();
        $this->actingAs($this->usuario(UserRole::Docente))->get(route('academico.calificaciones.boletines.pdf', $individual))->assertForbidden();
    }

    public function test_solo_el_director_de_grupo_registra_observaciones_entre_los_docentes(): void
    {
        $datos = [
            'grupo_id' => $this->grupo->id,
            'periodo_id' => $this->p2->id,
            'comportamiento' => [$this->mat['beto']->id => '3.8', $this->mat['ana']->id => ''],
            'observacion' => [$this->mat['beto']->id => 'Mejorar puntualidad.', $this->mat['ana']->id => ''],
        ];

        $this->actingAs($this->docenteMate)->post(route('academico.calificaciones.boletines.observaciones.store'), $datos)->assertForbidden();
        $this->actingAs($this->docenteMate)->get(route('academico.calificaciones.boletines.observaciones', ['grupo' => $this->grupo->id]))->assertForbidden();

        $this->actingAs($this->director)->get(route('academico.calificaciones.boletines.observaciones', ['grupo' => $this->grupo->id, 'periodo' => $this->p2->id]))
            ->assertOk()
            ->assertSee('Excelente período.');

        $this->actingAs($this->director)->post(route('academico.calificaciones.boletines.observaciones.store'), $datos)->assertRedirect();

        $beto = BoletinObservacion::where('matricula_id', $this->mat['beto']->id)->where('periodo_id', $this->p2->id)->sole();
        $this->assertEquals(3.8, (float) $beto->nota_comportamiento);
        $this->assertSame('Mejorar puntualidad.', $beto->observacion);
        $this->assertSame($this->director->id, $beto->registrado_por_id);

        // Vaciar ambos campos borra el registro.
        $this->assertDatabaseMissing('boletin_observaciones', ['matricula_id' => $this->mat['ana']->id]);
    }

    public function test_rechaza_notas_de_comportamiento_fuera_de_rango(): void
    {
        $this->actingAs($this->usuario(UserRole::Directivo))
            ->post(route('academico.calificaciones.boletines.observaciones.store'), [
                'grupo_id' => $this->grupo->id,
                'periodo_id' => $this->p2->id,
                'comportamiento' => [$this->mat['beto']->id => '7'],
            ])
            ->assertSessionHasErrors('comportamiento.'.$this->mat['beto']->id);
    }
}
