<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReportesTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(UserRole $rol): User
    {
        return User::factory()->create(['role' => $rol, 'active' => true, 'username' => fake()->unique()->numerify('########')]);
    }

    /**
     * Cada reporte del catálogo apunta a una ruta GET existente cuyo middleware `rol`
     * deja entrar a todos los roles a los que se le lista, y los de Financiero exigen el módulo.
     */
    public function test_el_catalogo_coincide_con_el_control_de_acceso_de_las_rutas(): void
    {
        foreach (config('reportes.reportes') as $reporte) {
            $this->assertArrayHasKey($reporte['categoria'], config('reportes.categorias'), $reporte['titulo']);
            $this->assertNotEmpty($reporte['formatos'], $reporte['titulo']);

            $ruta = Route::getRoutes()->match(Request::create($reporte['href'], 'GET'));
            $this->assertNotSame('coming-soon', $ruta->getName(), "{$reporte['href']} es una página Próximamente");

            $middleware = $ruta->gatherMiddleware();
            foreach ($middleware as $m) {
                if (Str::startsWith($m, 'rol:')) {
                    $permitidos = explode(',', Str::after($m, 'rol:'));
                    foreach ($reporte['roles'] as $rol) {
                        $this->assertContains($rol, $permitidos, "{$reporte['href']} no deja entrar al rol {$rol}");
                    }
                }
            }

            if (in_array('modulo:financiero', $middleware, true)) {
                $this->assertSame('financiero', $reporte['permiso'] ?? null, "{$reporte['href']} necesita 'permiso' => 'financiero'");
            }
        }
    }

    public function test_cada_rol_ve_solo_sus_reportes(): void
    {
        $this->actingAs($this->usuario(UserRole::Estudiante))->get('/cuenta/reportes')
            ->assertOk()
            ->assertSee('Mis calificaciones')
            ->assertDontSee('Listado de estudiantes')
            ->assertDontSee('Calificaciones de mis hijos')
            ->assertDontSee('Consultas de ingresos');

        $this->actingAs($this->usuario(UserRole::Acudiente))->get('/cuenta/reportes')
            ->assertOk()
            ->assertSee('Calificaciones de mis hijos')
            ->assertDontSee('Mis calificaciones')
            ->assertDontSee('Consolidado de calificaciones');

        $this->actingAs($this->usuario(UserRole::Docente))->get('/cuenta/reportes')
            ->assertOk()
            ->assertSee('Planillas de calificaciones')
            ->assertSee('Observador del alumno')
            ->assertDontSee('Consolidado de calificaciones')
            ->assertDontSee('Constancia de estudio');
    }

    public function test_financiero_solo_aparece_con_el_permiso_del_modulo(): void
    {
        $this->actingAs($this->usuario(UserRole::Administrativo))->get('/cuenta/reportes')
            ->assertOk()
            ->assertSee('Libro de matrícula')
            ->assertDontSee('Consultas de ingresos');

        $this->actingAs($this->usuario(UserRole::Directivo))->get('/cuenta/reportes')
            ->assertOk()
            ->assertSee('Libro de matrícula')
            ->assertSee('Consultas de ingresos');
    }
}
