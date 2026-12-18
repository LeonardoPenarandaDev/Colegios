<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Area;
use App\Models\Asignacion;
use App\Models\Curso;
use App\Models\Estudiante;
use App\Models\Grado;
use App\Models\Grupo;
use App\Models\Jornada;
use App\Models\Matricula;
use App\Models\Mensaje;
use App\Models\Sede;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MensajeriaTest extends TestCase
{
    use RefreshDatabase;

    private User $directivo;
    private User $docente601;
    private User $docente701;
    private User $estudiante601;
    private User $estudiante601b;
    private User $estudiante701;
    private User $acudiente601;
    private User $acudiente601b;

    protected function setUp(): void
    {
        parent::setUp();

        $anio = (int) date('Y');
        $sede = Sede::create(['nombre' => 'Principal']);
        $jornada = Jornada::create(['nombre' => 'Mañana']);
        $grado6 = Grado::create(['nombre' => 'Sexto', 'nivel' => 'Secundaria']);
        $grado7 = Grado::create(['nombre' => 'Séptimo', 'nivel' => 'Secundaria']);
        $curso6 = Curso::create(['grado_id' => $grado6->id, 'sede_id' => $sede->id, 'jornada_id' => $jornada->id, 'anio_lectivo' => $anio]);
        $curso7 = Curso::create(['grado_id' => $grado7->id, 'sede_id' => $sede->id, 'jornada_id' => $jornada->id, 'anio_lectivo' => $anio]);
        $g601 = Grupo::create(['curso_id' => $curso6->id, 'nombre' => '601']);
        $g701 = Grupo::create(['curso_id' => $curso7->id, 'nombre' => '701']);
        $area = Area::create(['nombre' => 'Matemáticas']);

        $this->directivo = $this->usuario(UserRole::Directivo, 'dir');
        $this->docente601 = $this->usuario(UserRole::Docente, 'doc601');
        $this->docente701 = $this->usuario(UserRole::Docente, 'doc701');
        Asignacion::create(['grupo_id' => $g601->id, 'area_id' => $area->id, 'docente_id' => $this->docente601->id]);
        Asignacion::create(['grupo_id' => $g701->id, 'area_id' => $area->id, 'docente_id' => $this->docente701->id]);

        [$this->estudiante601, $e601] = $this->estudiante('est601', $g601, $anio);
        [$this->estudiante601b, $e601b] = $this->estudiante('est601b', $g601, $anio);
        [$this->estudiante701] = $this->estudiante('est701', $g701, $anio);

        $this->acudiente601 = $this->usuario(UserRole::Acudiente, 'acu601');
        $this->acudiente601b = $this->usuario(UserRole::Acudiente, 'acu601b');
        DB::table('acudientes_estudiantes')->insert([
            ['acudiente_user_id' => $this->acudiente601->id, 'estudiante_id' => $e601->id],
            ['acudiente_user_id' => $this->acudiente601b->id, 'estudiante_id' => $e601b->id],
        ]);
    }

    private function usuario(UserRole $rol, string $username): User
    {
        return User::factory()->create(['role' => $rol, 'username' => $username, 'name' => ucfirst($username)]);
    }

    private function estudiante(string $username, Grupo $grupo, int $anio): array
    {
        $user = $this->usuario(UserRole::Estudiante, $username);
        $est = Estudiante::create(['tipo_documento' => 'TI', 'numero_documento' => $username, 'nombres' => $username, 'apellidos' => 'Prueba', 'user_id' => $user->id]);
        Matricula::create(['estudiante_id' => $est->id, 'grupo_id' => $grupo->id, 'anio_lectivo' => $anio, 'estado' => 'Activo', 'fecha_matricula' => now()]);

        return [$user, $est];
    }

    private function enviar(User $de, array $para, array $extra = [])
    {
        return $this->actingAs($de)->post(route('account.mensajes.store'), [
            'para' => array_map(fn (User $u) => $u->id, $para),
            'asunto' => 'Asunto de prueba',
            'cuerpo' => 'Cuerpo de prueba',
        ] + $extra);
    }

    public function test_docente_escribe_a_estudiante_de_su_grupo_y_este_lo_lee(): void
    {
        $this->enviar($this->docente601, [$this->estudiante601])->assertRedirect();

        $this->actingAs($this->estudiante601)->get(route('account.mensajes.index'))
            ->assertOk()->assertSee('Asunto de prueba')->assertSee('Doc601');

        $mensaje = Mensaje::first();
        $this->assertDatabaseHas('mensaje_destinatarios', ['mensaje_id' => $mensaje->id, 'user_id' => $this->estudiante601->id, 'leido_at' => null]);

        $this->actingAs($this->estudiante601)->get(route('account.mensajes.show', $mensaje))->assertOk()->assertSee('Cuerpo de prueba');
        $this->assertNotNull(DB::table('mensaje_destinatarios')->where('user_id', $this->estudiante601->id)->value('leido_at'));
    }

    public function test_docente_no_puede_escribir_a_estudiante_de_otro_grupo(): void
    {
        $this->enviar($this->docente601, [$this->estudiante701])->assertSessionHasErrors('para');
        $this->assertDatabaseCount('mensajes', 0);
    }

    public function test_estudiante_no_puede_escribir_a_otro_estudiante_pero_si_a_su_docente(): void
    {
        $this->enviar($this->estudiante601, [$this->estudiante601b])->assertSessionHasErrors('para');
        $this->enviar($this->estudiante601, [$this->docente701])->assertSessionHasErrors('para');

        $this->enviar($this->estudiante601, [$this->docente601, $this->estudiante601b])->assertSessionHasNoErrors();
        $this->assertSame([$this->docente601->id], Mensaje::first()->destinatarios()->pluck('user_id')->all());
    }

    public function test_acudiente_escribe_solo_a_docentes_de_su_hijo_y_directivos(): void
    {
        $this->enviar($this->acudiente601, [$this->docente701])->assertSessionHasErrors('para');
        $this->enviar($this->acudiente601, [$this->acudiente601b])->assertSessionHasErrors('para');
        $this->enviar($this->acudiente601, [$this->docente601, $this->directivo])->assertSessionHasNoErrors();
        $this->assertSame(2, Mensaje::first()->destinatarios()->count());
    }

    public function test_envio_masivo_y_respuestas_privadas(): void
    {
        $this->acudiente601->update(['name' => 'Acudiente Uno']);
        $grupo = Grupo::where('nombre', '601')->first();
        $this->actingAs($this->directivo)->post(route('account.mensajes.store'), [
            'masivo' => ["grupo:{$grupo->id}:acudientes"],
            'asunto' => 'Reunión de padres',
            'cuerpo' => 'Los esperamos el viernes.',
        ])->assertSessionHasNoErrors();

        $original = Mensaje::first();
        $this->assertEqualsCanonicalizing(
            [$this->acudiente601->id, $this->acudiente601b->id],
            $original->destinatarios()->pluck('user_id')->all()
        );

        // La respuesta de un acudiente va solo al directivo, no a los demás acudientes.
        $this->actingAs($this->acudiente601)->post(route('account.mensajes.responder', $original), ['cuerpo' => 'Confirmo asistencia'])
            ->assertSessionHasNoErrors();
        $respuesta = Mensaje::whereNotNull('hilo_id')->first();
        $this->assertSame([$this->directivo->id], $respuesta->destinatarios()->pluck('user_id')->all());
        $this->assertSame('Re: Reunión de padres', $respuesta->asunto);

        // El otro acudiente no ve esa respuesta, ni dentro de la conversación ni abriéndola directamente,
        // y tampoco ve los nombres de los demás destinatarios del envío masivo (copia oculta).
        $this->actingAs($this->acudiente601b)->get(route('account.mensajes.show', $original))
            ->assertOk()->assertDontSee('Confirmo asistencia')->assertDontSee('Acudiente Uno')->assertSee('ti y 1 persona más');
        $this->actingAs($this->acudiente601b)->get(route('account.mensajes.show', $respuesta))->assertForbidden();

        // El directivo ve la conversación completa con ese acudiente.
        $this->actingAs($this->directivo)->get(route('account.mensajes.show', $respuesta))
            ->assertOk()->assertSee('Los esperamos el viernes.')->assertSee('Confirmo asistencia');
    }

    public function test_quien_no_participa_no_ve_el_mensaje_ni_el_adjunto(): void
    {
        Storage::fake('local');
        $this->enviar($this->docente601, [$this->estudiante601], ['adjunto' => UploadedFile::fake()->create('guia.pdf', 100)]);
        $mensaje = Mensaje::first();
        Storage::disk('local')->assertExists($mensaje->adjunto_path);

        $this->actingAs($this->estudiante601)->get(route('account.mensajes.adjunto', $mensaje))->assertOk();
        $this->actingAs($this->estudiante701)->get(route('account.mensajes.show', $mensaje))->assertForbidden();
        $this->actingAs($this->estudiante701)->get(route('account.mensajes.adjunto', $mensaje))->assertNotFound();
    }

    public function test_eliminar_solo_lo_oculta_para_quien_elimina(): void
    {
        $this->enviar($this->docente601, [$this->estudiante601, $this->acudiente601]);
        $mensaje = Mensaje::first();

        $this->actingAs($this->estudiante601)->delete(route('account.mensajes.destroy', $mensaje))->assertRedirect();
        $this->actingAs($this->estudiante601)->get(route('account.mensajes.index'))->assertDontSee('Asunto de prueba');
        $this->actingAs($this->acudiente601)->get(route('account.mensajes.index'))->assertSee('Asunto de prueba');
        $this->actingAs($this->docente601)->get(route('account.mensajes.index', ['carpeta' => 'enviados']))->assertSee('Asunto de prueba');
    }

    public function test_la_campana_muestra_los_no_leidos(): void
    {
        $this->enviar($this->directivo, [$this->docente601]);

        $this->actingAs($this->docente601)->get(route('dashboard'))
            ->assertOk()->assertSee('1 mensaje(s) sin leer')->assertSee('Asunto de prueba');
    }
}
