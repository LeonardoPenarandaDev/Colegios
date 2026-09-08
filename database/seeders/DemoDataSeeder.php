<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\AccesoRapido;
use App\Models\Area;
use App\Models\Asignacion;
use App\Models\Aviso;
use App\Models\Calificacion;
use App\Models\ConceptoCobro;
use App\Models\Curso;
use App\Models\Estudiante;
use App\Models\Grado;
use App\Models\Grupo;
use App\Models\Horario;
use App\Models\Jornada;
use App\Models\Matricula;
use App\Models\Pago;
use App\Models\Periodo;
use App\Models\Recibo;
use App\Models\Retardo;
use App\Models\InasistenciaEstudiante;
use App\Models\Sede;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    private const PASSWORD = 'password';

    public function run(): void
    {
        $anio = (int) now()->format('Y');

        $sede = Sede::firstOrCreate(['nombre' => 'Sede Principal'], ['direccion' => 'Calle 10 # 5-20', 'telefono' => '3000000000', 'principal' => true]);
        $jornada = Jornada::firstOrCreate(['nombre' => 'Mañana'], ['hora_inicio' => '06:30', 'hora_fin' => '12:30']);

        $grados = collect([
            ['nombre' => 'Sexto', 'orden' => 6],
            ['nombre' => 'Séptimo', 'orden' => 7],
            ['nombre' => 'Octavo', 'orden' => 8],
        ])->map(fn ($g) => Grado::firstOrCreate(['nombre' => $g['nombre']], ['nivel' => 'Secundaria', 'orden' => $g['orden']]));

        $grupos = $grados->mapWithKeys(function ($grado) use ($sede, $jornada, $anio) {
            $curso = Curso::firstOrCreate([
                'grado_id' => $grado->id, 'sede_id' => $sede->id, 'jornada_id' => $jornada->id, 'anio_lectivo' => $anio,
            ]);
            $nombreGrupo = $grado->orden.'01';
            $grupo = Grupo::firstOrCreate(['curso_id' => $curso->id, 'nombre' => $nombreGrupo]);

            return [$grado->nombre => $grupo];
        });

        $areas = collect(['Matemáticas', 'Español', 'Ciencias Naturales', 'Sociales', 'Inglés'])
            ->map(fn ($nombre) => Area::firstOrCreate(['nombre' => $nombre]));

        // Docentes
        $docenteDemo = User::where('username', 'docente')->first();
        $docentesInfo = [
            ['name' => 'Ana Martínez', 'documento' => '10001001', 'area' => 'Matemáticas'],
            ['name' => 'Carlos Rodríguez', 'documento' => '10001002', 'area' => 'Español'],
            ['name' => 'Laura Gómez', 'documento' => '10001003', 'area' => 'Ciencias Naturales'],
            ['name' => 'Jorge Pérez', 'documento' => '10001004', 'area' => 'Inglés'],
        ];

        $docentesPorArea = [];
        foreach ($docentesInfo as $info) {
            $docente = User::firstOrCreate(
                ['username' => $info['documento']],
                [
                    'name' => $info['name'],
                    'email' => \Illuminate\Support\Str::slug($info['name']).'@docentes.colegios.test',
                    'role' => UserRole::Docente,
                    'password' => Hash::make(self::PASSWORD),
                ]
            );
            $docentesPorArea[$info['area']] = $docente;
        }
        $docentesPorArea['Sociales'] = $docenteDemo;

        // Asignaciones + horarios
        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
        $horaBase = 7;
        foreach ($grupos as $nombreGrado => $grupo) {
            $diaIndex = 0;
            foreach ($areas as $area) {
                $docente = $docentesPorArea[$area->nombre];
                $asignacion = Asignacion::firstOrCreate([
                    'grupo_id' => $grupo->id, 'area_id' => $area->id,
                ], ['docente_id' => $docente->id]);

                $dia = $dias[$diaIndex % count($dias)];
                $horaInicio = sprintf('%02d:00', $horaBase + ($diaIndex % 4));
                $horaFin = sprintf('%02d:00', $horaBase + ($diaIndex % 4) + 1);

                Horario::firstOrCreate([
                    'asignacion_id' => $asignacion->id, 'dia_semana' => $dia,
                ], ['hora_inicio' => $horaInicio, 'hora_fin' => $horaFin]);

                $diaIndex++;
            }
        }

        // Periodos
        $periodos = collect([
            ['nombre' => 'Periodo 1', 'orden' => 1],
            ['nombre' => 'Periodo 2', 'orden' => 2],
        ])->map(fn ($p) => Periodo::firstOrCreate(
            ['nombre' => $p['nombre'], 'anio_lectivo' => $anio],
            ['orden' => $p['orden'], 'abierto' => true, 'boletin_habilitado' => true]
        ));

        // Estudiantes (3 por grupo) + matrículas + accesos + notas
        $nombresEstudiantes = [
            'Sexto' => [['Mariana', 'López'], ['Santiago', 'Herrera'], ['Isabella', 'Ríos']],
            'Séptimo' => [['Samuel', 'Castro'], ['Valentina', 'Ortiz'], ['Emiliano', 'Ramírez']],
            'Octavo' => [['Camila', 'Suárez'], ['Nicolás', 'Vargas'], ['Antonia', 'Vargas']],
        ];

        $credencialesEstudiantes = [];
        $documentoBase = 20001001;

        foreach ($nombresEstudiantes as $nombreGrado => $lista) {
            $grupo = $grupos[$nombreGrado];

            foreach ($lista as [$nombres, $apellidos]) {
                $documento = (string) $documentoBase++;

                $estudiante = Estudiante::firstOrCreate(
                    ['numero_documento' => $documento],
                    [
                        'tipo_documento' => 'TI',
                        'nombres' => $nombres,
                        'apellidos' => $apellidos,
                        'fecha_nacimiento' => now()->subYears(11 + $grupo->curso->grado->orden - 6)->format('Y-m-d'),
                        'genero' => 'Otro',
                        'acudiente_nombre' => 'Acudiente de '.$nombres,
                        'acudiente_telefono' => '300'.random_int(1000000, 9999999),
                    ]
                );

                $matricula = Matricula::firstOrCreate(
                    ['estudiante_id' => $estudiante->id, 'grupo_id' => $grupo->id, 'anio_lectivo' => $anio],
                    ['estado' => 'Activo', 'fecha_matricula' => now()->subMonths(6)->format('Y-m-d')]
                );

                if (! $estudiante->user_id) {
                    $user = User::create([
                        'name' => $estudiante->nombreCompleto(),
                        'username' => $documento,
                        'email' => \Illuminate\Support\Str::slug($documento).'@estudiantes.colegios.test',
                        'role' => UserRole::Estudiante,
                        'password' => Hash::make(self::PASSWORD),
                    ]);
                    $estudiante->update(['user_id' => $user->id]);
                }

                $credencialesEstudiantes[] = [
                    'nombre' => $estudiante->nombreCompleto(),
                    'grupo' => $grupo->nombre,
                    'usuario' => $documento,
                ];

                // Notas para las 5 áreas x 2 períodos
                foreach ($periodos as $periodo) {
                    foreach ($areas as $area) {
                        $asignacion = Asignacion::where('grupo_id', $grupo->id)->where('area_id', $area->id)->first();
                        Calificacion::firstOrCreate([
                            'matricula_id' => $matricula->id, 'asignacion_id' => $asignacion->id, 'periodo_id' => $periodo->id,
                        ], ['valor' => round(random_int(30, 50) / 10, 1)]);
                    }
                }

                // Comportamiento de muestra
                if (random_int(0, 1) === 1) {
                    Retardo::firstOrCreate([
                        'estudiante_id' => $estudiante->id, 'fecha' => now()->subDays(random_int(1, 20))->format('Y-m-d'),
                    ], ['hora_llegada' => '07:15', 'observacion' => 'Llegada tarde por transporte']);
                }
                if (random_int(0, 2) === 0) {
                    InasistenciaEstudiante::firstOrCreate([
                        'estudiante_id' => $estudiante->id, 'fecha' => now()->subDays(random_int(1, 25))->format('Y-m-d'),
                    ], ['justificada' => true, 'motivo_justificacion' => 'Cita médica']);
                }

                // Financiero: concepto pensión + un recibo (algunos pagados, otros pendientes)
                $pension = ConceptoCobro::firstOrCreate(
                    ['nombre' => 'Pensión mensual'],
                    ['periodicidad' => 'Mensual', 'valor' => 180000, 'activo' => true]
                );

                $recibo = Recibo::firstOrCreate([
                    'estudiante_id' => $estudiante->id, 'concepto_cobro_id' => $pension->id,
                    'anio_lectivo' => $anio, 'periodo_referencia' => 'Marzo',
                ], [
                    'valor_base' => 180000, 'descuento_porcentaje' => 0, 'valor_final' => 180000,
                    'fecha_emision' => now()->subDays(15)->format('Y-m-d'),
                    'fecha_vencimiento' => now()->addDays(5)->format('Y-m-d'),
                    'estado' => 'Pendiente',
                ]);

                if (random_int(0, 1) === 1 && $recibo->wasRecentlyCreated) {
                    Pago::create([
                        'recibo_id' => $recibo->id, 'fecha_pago' => now()->subDays(10)->format('Y-m-d'),
                        'monto' => 180000, 'metodo_pago' => 'Transferencia',
                        'registrado_por_id' => User::where('username', 'administrativo')->value('id'),
                    ]);
                    $recibo->update(['estado' => 'Pagado']);
                }
            }
        }

        // Acudientes: uno por estudiante, y un caso de hermanos (Nicolás y Antonia Vargas comparten acudiente)
        $credencialesAcudientes = [];
        $documentoAcudienteBase = 30001001;
        $acudienteVargas = null;

        foreach (Estudiante::with('user')->get() as $estudiante) {
            if ($estudiante->acudientesUsuarios()->exists()) {
                continue;
            }

            if ($estudiante->apellidos === 'Vargas' && $acudienteVargas) {
                $estudiante->acudientesUsuarios()->attach($acudienteVargas->id, ['parentesco' => 'Padre']);

                continue;
            }

            $documento = (string) $documentoAcudienteBase++;
            $acudiente = User::create([
                'name' => 'Acudiente de '.$estudiante->nombres,
                'username' => $documento,
                'email' => \Illuminate\Support\Str::slug($documento).'@acudientes.colegios.test',
                'role' => UserRole::Acudiente,
                'password' => Hash::make(self::PASSWORD),
            ]);
            $estudiante->acudientesUsuarios()->attach($acudiente->id, ['parentesco' => 'Madre']);

            $credencialesAcudientes[] = [
                'nombre' => $acudiente->name,
                'hijo' => $estudiante->nombreCompleto(),
                'usuario' => $documento,
            ];

            if ($estudiante->apellidos === 'Vargas') {
                $acudienteVargas = $acudiente;
            }
        }

        // Avisos y accesos rápidos del dashboard (si aún no existen)
        if (Aviso::count() === 0) {
            Aviso::create(['titulo' => 'Bienvenida', 'mensaje' => 'Bienvenidos al nuevo sistema de gestión educativa', 'color' => 'indigo', 'orden' => 1]);
            Aviso::create(['titulo' => 'Matrículas', 'mensaje' => 'Matrículas abiertas para el próximo año lectivo', 'color' => 'amber', 'orden' => 2]);
        }
        if (AccesoRapido::count() === 0) {
            AccesoRapido::create(['icono' => '📅', 'etiqueta' => 'Calendario', 'href' => '/academico/planeacion/calendario', 'orden' => 1]);
            AccesoRapido::create(['icono' => '✉️', 'etiqueta' => 'Mensajes', 'href' => '/cuenta/buzon-mensajes', 'orden' => 2]);
        }

        $this->command?->info('Datos de demostración creados.');
        $this->command?->table(['Estudiante', 'Grupo', 'Usuario'], $credencialesEstudiantes);
        $this->command?->table(['Acudiente', 'Hijo(a)', 'Usuario'], $credencialesAcudientes);
        $this->command?->info('Docentes: '.collect($docentesInfo)->map(fn ($d) => "{$d['name']} ({$d['documento']})")->implode(', '));
        $this->command?->info('Contraseña para todas las cuentas nuevas: '.self::PASSWORD);
    }
}
