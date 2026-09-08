<?php

namespace App\Http\Controllers\Administrativo\Personal;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\ColegioDato;
use App\Models\HojaVida;
use App\Models\Jornada;
use App\Models\Sede;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PersonalController extends Controller
{
    public const ROLES = [
        'directivos' => ['role' => UserRole::Directivo, 'label' => 'Directivos'],
        'administrativos' => ['role' => UserRole::Administrativo, 'label' => 'Administrativos'],
        'docentes' => ['role' => UserRole::Docente, 'label' => 'Docentes'],
    ];

    public function index(Request $request, string $rol): View
    {
        abort_unless(array_key_exists($rol, self::ROLES), 404);

        $role = self::ROLES[$rol]['role'];

        return view('administrativo.personal.index', [
            'rolSlug' => $rol,
            'rolLabel' => self::ROLES[$rol]['label'],
            'esDocentes' => $rol === 'docentes',
            'usuarios' => User::where('role', $role)->with('hojaVida')->orderBy('name')->get(),
            'editando' => $request->filled('editar')
                ? User::where('role', $role)->with('hojaVida')->find($request->integer('editar'))
                : null,
            'sedes' => Sede::orderBy('nombre')->get(),
            'areas' => Area::orderBy('nombre')->get(),
            'jornadas' => Jornada::orderBy('nombre')->get(),
            'nivelesAcademicos' => HojaVida::NIVELES_ACADEMICOS,
            'permisosEspeciales' => HojaVida::PERMISOS_ESPECIALES,
        ]);
    }

    public function store(Request $request, string $rol): RedirectResponse
    {
        abort_unless(array_key_exists($rol, self::ROLES), 404);

        $role = self::ROLES[$rol]['role'];
        $userId = $request->input('id');
        $hojaVidaId = $userId ? User::find($userId)?->hojaVida?->id : null;

        $validated = $request->validate([
            'id' => ['nullable', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($userId)],

            // Datos personales
            'tipo_documento' => ['nullable', 'in:RC,TI,CC,CE,PA'],
            'numero_documento' => ['required', 'string', 'max:50', Rule::unique('hoja_vidas')->ignore($hojaVidaId)],
            'codigo_docente' => ['nullable', 'string', 'max:50'],
            'lugar_expedicion' => ['nullable', 'string', 'max:255'],
            'fecha_nacimiento' => ['nullable', 'date'],
            'lugar_nacimiento' => ['nullable', 'string', 'max:255'],
            'genero' => ['nullable', 'in:M,F'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'barrio' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'celular' => ['nullable', 'string', 'max:50'],
            'tipo_sangre' => ['nullable', 'string', 'max:10'],
            'email_institucional' => ['nullable', 'email', 'max:255'],

            // Datos laborales
            'profesion' => ['nullable', 'string', 'max:255'],
            'cargo' => ['nullable', 'string', 'max:255'],
            'sede_id' => ['nullable', 'exists:sedes,id'],
            'decreto_nombramiento' => ['nullable', 'string', 'max:255'],
            'decreto_traslado' => ['nullable', 'string', 'max:255'],
            'escalafon' => ['nullable', 'string', 'max:100'],
            'nivel_ensenanza' => ['nullable', 'string', 'max:100'],
            'area_id' => ['nullable', 'exists:areas,id'],
            'jornada_id' => ['nullable', 'exists:jornadas,id'],
            'horario_extendido' => ['nullable', 'boolean'],
            'caracter' => ['nullable', 'string', 'max:255'],
            'asignatura_principal' => ['nullable', 'string', 'max:255'],
            'horario_atencion' => ['nullable', 'string', 'max:255'],
            'turnos_disciplina' => ['nullable', 'string', 'max:255'],
            'jefe_area' => ['nullable', 'boolean'],
            'fecha_ingreso' => ['nullable', 'date'],
            'experiencia_laboral_anios' => ['nullable', 'integer', 'min:0', 'max:80'],
            'tipo_vinculacion' => ['nullable', 'string', 'max:100'],
            'eps' => ['nullable', 'string', 'max:255'],

            // Datos académicos
            'datos_academicos' => ['nullable', 'array'],
            'datos_academicos.*.titulo' => ['nullable', 'string', 'max:255'],
            'datos_academicos.*.institucion' => ['nullable', 'string', 'max:255'],
            'datos_academicos.*.anio' => ['nullable', 'string', 'max:4'],
            'otros_estudios_formales' => ['nullable', 'string'],
            'maximo_nivel_educativo' => ['nullable', 'string', 'max:100'],

            // Otros estudios
            'formacion' => ['nullable', 'string'],
            'capacitacion' => ['nullable', 'string'],
            'habilidades' => ['nullable', 'string'],

            // Entorno personal de aprendizaje
            'blog_url' => ['nullable', 'string', 'max:255'],

            // Contactos de emergencia
            'contacto_emergencia_1_nombre' => ['nullable', 'string', 'max:255'],
            'contacto_emergencia_1_celular' => ['nullable', 'string', 'max:50'],
            'contacto_emergencia_2_nombre' => ['nullable', 'string', 'max:255'],
            'contacto_emergencia_2_celular' => ['nullable', 'string', 'max:50'],

            // Permisos especiales (publicación web)
            'permisos' => ['nullable', 'array'],
            'permisos.*' => ['in:'.implode(',', array_keys(HojaVida::PERMISOS_ESPECIALES))],

            'observaciones' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'numero_documento.unique' => 'Ya existe una persona registrada con ese número de documento.',
            'email.unique' => 'Ya existe una cuenta con ese correo electrónico.',
        ]);

        $datosAcademicos = collect($validated['datos_academicos'] ?? [])
            ->filter(fn ($nivel) => filled($nivel['titulo'] ?? null) || filled($nivel['institucion'] ?? null) || filled($nivel['anio'] ?? null))
            ->map(fn ($nivel) => [
                'titulo' => $nivel['titulo'] ?? null,
                'institucion' => $nivel['institucion'] ?? null,
                'anio' => $nivel['anio'] ?? null,
            ])
            ->all();

        $permisosSeleccionados = $validated['permisos'] ?? [];

        $status = 'Registro guardado correctamente.';

        if ($userId) {
            $user = User::findOrFail($userId);
            $user->update(['name' => $validated['name'], 'email' => $validated['email']]);
        } else {
            $username = $validated['numero_documento'];
            $passwordElegida = $validated['password'] ?? null;
            $password = $passwordElegida ?: 'colegio'.random_int(1000, 9999);

            $user = User::create([
                'name' => $validated['name'],
                'username' => $username,
                'email' => $validated['email'],
                'role' => $role,
                'password' => Hash::make($password),
            ]);

            $status = $passwordElegida
                ? "Registrado correctamente. Usuario: {$username} (la contraseña es la que definiste)."
                : "Registrado correctamente. Usuario: {$username} · Contraseña temporal: {$password}";
        }

        $camposDirectos = collect($validated)->only([
            'tipo_documento', 'numero_documento', 'codigo_docente', 'lugar_expedicion',
            'fecha_nacimiento', 'lugar_nacimiento', 'genero',
            'direccion', 'barrio', 'telefono', 'celular', 'tipo_sangre', 'email_institucional',
            'profesion', 'cargo', 'sede_id', 'decreto_nombramiento', 'decreto_traslado',
            'escalafon', 'nivel_ensenanza', 'area_id', 'jornada_id', 'caracter',
            'asignatura_principal', 'horario_atencion', 'turnos_disciplina',
            'fecha_ingreso', 'experiencia_laboral_anios', 'tipo_vinculacion', 'eps',
            'otros_estudios_formales', 'maximo_nivel_educativo',
            'formacion', 'capacitacion', 'habilidades', 'blog_url',
            'contacto_emergencia_1_nombre', 'contacto_emergencia_1_celular',
            'contacto_emergencia_2_nombre', 'contacto_emergencia_2_celular',
            'observaciones',
        ])->all();

        HojaVida::updateOrCreate(
            ['user_id' => $user->id],
            $camposDirectos + [
                'horario_extendido' => $request->boolean('horario_extendido'),
                'jefe_area' => $request->boolean('jefe_area'),
                'datos_academicos' => $datosAcademicos,
                'permiso_galeria_fotos' => in_array('permiso_galeria_fotos', $permisosSeleccionados, true),
                'permiso_mensaje_principal' => in_array('permiso_mensaje_principal', $permisosSeleccionados, true),
                'permiso_imagenes_iniciales' => in_array('permiso_imagenes_iniciales', $permisosSeleccionados, true),
                'permiso_circulares' => in_array('permiso_circulares', $permisosSeleccionados, true),
                'permiso_licitaciones' => in_array('permiso_licitaciones', $permisosSeleccionados, true),
                'permiso_proyectos' => in_array('permiso_proyectos', $permisosSeleccionados, true),
                'permiso_pei_sie' => in_array('permiso_pei_sie', $permisosSeleccionados, true),
                'permiso_gobierno_escolar' => in_array('permiso_gobierno_escolar', $permisosSeleccionados, true),
                'permiso_plan_aula_pdf' => in_array('permiso_plan_aula_pdf', $permisosSeleccionados, true),
            ]
        );

        return redirect()->route('administrativo.personal.index', $rol)->with('status', $status);
    }

    public function hojaVida(string $rol, User $usuario): View
    {
        abort_unless(array_key_exists($rol, self::ROLES), 404);
        abort_unless($usuario->role === self::ROLES[$rol]['role'], 404);

        return view('administrativo.personal.hoja-vida-imprimir', [
            'usuario' => $usuario->load(['hojaVida.sede', 'hojaVida.area', 'hojaVida.jornada']),
            'rolLabel' => self::ROLES[$rol]['label'],
            'nivelesAcademicos' => HojaVida::NIVELES_ACADEMICOS,
            'permisosEspeciales' => HojaVida::PERMISOS_ESPECIALES,
            'colegio' => ColegioDato::actual(),
        ]);
    }

    public function destroy(string $rol, User $usuario): RedirectResponse
    {
        abort_unless(array_key_exists($rol, self::ROLES), 404);

        $usuario->delete();

        return back()->with('status', 'Registro eliminado.');
    }

    public function restablecer(string $rol, User $usuario): RedirectResponse
    {
        abort_unless(array_key_exists($rol, self::ROLES), 404);

        $tempPassword = 'colegio'.random_int(1000, 9999);
        $usuario->forceFill(['password' => Hash::make($tempPassword)])->save();

        return back()->with('status', "Contraseña restablecida. Nueva contraseña temporal: {$tempPassword}");
    }
}
