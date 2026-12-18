<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Estudiante;
use App\Models\Permiso;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccesoPorRolTest extends TestCase
{
    use RefreshDatabase;

    /** Pantallas de gestión que solo usan directivos y administrativos. */
    private const SOLO_PERSONAL = [
        '/administrativo/estudiante/listar',
        '/administrativo/estudiante/claves-acceso',
        '/administrativo/personal/docentes',
        '/academico/colegio/datos-generales',
        '/academico/estadisticas/rendimiento',
        '/academico/calificaciones/periodos',
        '/comportamiento/citaciones',
        '/varios/carnet/docentes',
    ];

    /** Pantallas del personal que también usa el docente. */
    private const PERSONAL_Y_DOCENTE = [
        '/academico/calificaciones/planillas',
        '/comportamiento/disciplina',
        '/academico/documentos/plan-aula',
    ];

    private function usuario(UserRole $rol): User
    {
        return User::factory()->create(['role' => $rol, 'active' => true, 'username' => fake()->unique()->numerify('########')]);
    }

    public function test_estudiante_y_acudiente_no_entran_a_pantallas_del_personal(): void
    {
        foreach ([UserRole::Estudiante, UserRole::Acudiente] as $rol) {
            $user = $this->usuario($rol);

            foreach ([...self::SOLO_PERSONAL, ...self::PERSONAL_Y_DOCENTE] as $url) {
                $this->actingAs($user)->get($url)->assertForbidden();
            }
        }
    }

    public function test_docente_no_entra_a_pantallas_solo_de_personal(): void
    {
        $docente = $this->usuario(UserRole::Docente);

        foreach (self::SOLO_PERSONAL as $url) {
            $this->actingAs($docente)->get($url)->assertForbidden();
        }
    }

    public function test_estudiante_no_puede_cambiar_claves_ni_datos_del_colegio(): void
    {
        $estudiante = $this->usuario(UserRole::Estudiante);
        $otro = $this->usuario(UserRole::Estudiante);
        $ficha = Estudiante::create(['tipo_documento' => 'TI', 'numero_documento' => $otro->username, 'nombres' => 'Otro', 'apellidos' => 'Estudiante', 'user_id' => $otro->id]);
        $claveAntes = $otro->password;

        $this->actingAs($estudiante)
            ->put('/academico/colegio/datos-generales', ['nombre' => 'Hackeado'])
            ->assertForbidden();

        $this->actingAs($estudiante)
            ->post("/administrativo/estudiante/claves-acceso/{$ficha->id}/restablecer")
            ->assertForbidden();

        $this->assertSame($claveAntes, $otro->fresh()->password);
    }

    public function test_cada_portal_es_solo_de_su_rol(): void
    {
        $portales = [
            '/docente/horario' => UserRole::Docente,
            '/estudiante/permisos' => UserRole::Estudiante,
            '/acudiente/permisos' => UserRole::Acudiente,
        ];

        foreach ($portales as $url => $dueno) {
            foreach (UserRole::cases() as $rol) {
                if ($rol === $dueno) {
                    continue;
                }
                $this->actingAs($this->usuario($rol))->get($url)->assertForbidden();
            }
        }
    }

    public function test_docente_gestiona_solo_sus_propios_permisos(): void
    {
        $docente = $this->usuario(UserRole::Docente);
        $otroDocente = $this->usuario(UserRole::Docente);

        $this->actingAs($docente)->post('/comportamiento/permisos/Docente', [
            'nombre_solicitante' => 'Yo',
            'motivo' => 'Cita médica',
            'fecha_inicio' => now()->toDateString(),
        ])->assertRedirect();

        $ajeno = Permiso::create([
            'nombre_solicitante' => 'Ajeno',
            'motivo' => 'Viaje',
            'fecha_inicio' => now()->toDateString(),
            'tipo_solicitante' => 'Docente',
            'registrado_por_id' => $otroDocente->id,
        ]);

        $this->actingAs($docente)->get('/comportamiento/permisos/Docente')
            ->assertOk()
            ->assertSee('Cita médica')
            ->assertDontSee('Ajeno');

        $this->actingAs($docente)->get('/comportamiento/permisos/Estudiante')->assertForbidden();
        $this->actingAs($docente)->post('/comportamiento/permisos/Estudiante', [])->assertForbidden();
        $this->actingAs($docente)->put("/comportamiento/permisos/registro/{$ajeno->id}", ['estado' => 'Aprobado'])->assertForbidden();
        $this->actingAs($docente)->delete("/comportamiento/permisos/registro/{$ajeno->id}")->assertForbidden();
        $this->assertDatabaseHas('permisos', ['id' => $ajeno->id, 'estado' => $ajeno->fresh()->estado]);
    }

    public function test_docente_solo_consulta_documentos_institucionales_y_sube_en_los_suyos(): void
    {
        $docente = $this->usuario(UserRole::Docente);

        $this->actingAs($docente)->get('/academico/documentos/pei')
            ->assertOk()
            ->assertDontSee('Subir documento');
        $this->actingAs($docente)->get('/academico/documentos/manual-sgc')->assertForbidden();
        $this->actingAs($docente)->post('/academico/documentos/pei', [])->assertForbidden();
        $this->actingAs($docente)->get('/academico/documentos/plan-aula')->assertOk();
    }

    public function test_personal_sigue_entrando_a_sus_pantallas(): void
    {
        foreach ([UserRole::Directivo, UserRole::Administrativo] as $rol) {
            $user = $this->usuario($rol);

            foreach (['/administrativo/estudiante/claves-acceso', '/academico/colegio/datos-generales', '/comportamiento/disciplina'] as $url) {
                $this->actingAs($user)->get($url)->assertOk();
            }
        }
    }
}
