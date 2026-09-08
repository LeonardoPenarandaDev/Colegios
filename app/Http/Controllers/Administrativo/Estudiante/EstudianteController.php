<?php

namespace App\Http\Controllers\Administrativo\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EstudianteController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = $request->query('q');

        $estudiantes = Estudiante::with(['matriculas' => fn ($q) => $q->where('anio_lectivo', now()->year)])
            ->when($busqueda, function ($query) use ($busqueda) {
                $query->where(function ($q) use ($busqueda) {
                    $q->where('nombres', 'like', "%{$busqueda}%")
                        ->orWhere('apellidos', 'like', "%{$busqueda}%")
                        ->orWhere('numero_documento', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('apellidos')
            ->get();

        return view('administrativo.estudiante.index', [
            'estudiantes' => $estudiantes,
            'busqueda' => $busqueda,
            'tiposDocumento' => Estudiante::TIPOS_DOCUMENTO,
            'generos' => Estudiante::GENEROS,
            'zonasResidencia' => Estudiante::ZONAS_RESIDENCIA,
            'estratos' => Estudiante::ESTRATOS,
            'regimenesSalud' => Estudiante::REGIMENES_SALUD,
            'discapacidades' => Estudiante::DISCAPACIDADES,
            'talentosExcepcionales' => Estudiante::TALENTOS_EXCEPCIONALES,
            'etnias' => Estudiante::ETNIAS,
            'conQuienVive' => Estudiante::CON_QUIEN_VIVE,
            'editando' => $request->filled('editar') ? Estudiante::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:estudiantes,id'],

            // Identificación
            'tipo_documento' => ['required', 'in:'.implode(',', Estudiante::TIPOS_DOCUMENTO)],
            'numero_documento' => [
                'required', 'string', 'max:50',
                Rule::unique('estudiantes')->ignore($request->input('id')),
            ],
            'fecha_expedicion_documento' => ['nullable', 'date'],
            'nombres' => ['required', 'string', 'max:255'],
            'apellidos' => ['required', 'string', 'max:255'],

            // Nacimiento
            'fecha_nacimiento' => ['nullable', 'date'],
            'pais_nacimiento' => ['nullable', 'string', 'max:100'],
            'departamento_nacimiento' => ['nullable', 'string', 'max:100'],
            'municipio_nacimiento' => ['nullable', 'string', 'max:100'],
            'genero' => ['nullable', 'in:'.implode(',', Estudiante::GENEROS)],

            // Residencia
            'direccion' => ['nullable', 'string', 'max:255'],
            'zona_residencia' => ['nullable', 'in:'.implode(',', Estudiante::ZONAS_RESIDENCIA)],
            'departamento_residencia' => ['nullable', 'string', 'max:100'],
            'municipio_residencia' => ['nullable', 'string', 'max:100'],
            'estrato' => ['nullable', 'in:'.implode(',', Estudiante::ESTRATOS)],
            'telefono' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],

            // Salud
            'tipo_sangre' => ['nullable', 'string', 'max:10'],
            'regimen_salud' => ['nullable', 'in:'.implode(',', Estudiante::REGIMENES_SALUD)],
            'eps' => ['nullable', 'string', 'max:255'],
            'sisben_nivel' => ['nullable', 'string', 'max:100'],

            // Condiciones especiales
            'discapacidad' => ['nullable', 'in:'.implode(',', Estudiante::DISCAPACIDADES)],
            'discapacidad_otra' => ['nullable', 'string', 'max:255'],
            'talento_excepcional' => ['nullable', 'in:'.implode(',', Estudiante::TALENTOS_EXCEPCIONALES)],
            'etnia' => ['nullable', 'in:'.implode(',', Estudiante::ETNIAS)],
            'nombre_comunidad_etnica' => ['nullable', 'string', 'max:255'],
            'victima_conflicto' => ['nullable', 'boolean'],

            // Beneficios y trayectoria
            'transporte_escolar' => ['nullable', 'boolean'],
            'restaurante_escolar' => ['nullable', 'boolean'],
            'internado' => ['nullable', 'boolean'],
            'repitente' => ['nullable', 'boolean'],
            'institucion_procedencia' => ['nullable', 'string', 'max:255'],
            'con_quien_vive' => ['nullable', 'in:'.implode(',', Estudiante::CON_QUIEN_VIVE)],

            'acudiente_nombre' => ['nullable', 'string', 'max:255'],
            'acudiente_telefono' => ['nullable', 'string', 'max:50'],
        ], [
            'numero_documento.unique' => 'Ya existe un estudiante con ese número de documento.',
        ]);

        $validated['victima_conflicto'] = $request->boolean('victima_conflicto');
        $validated['transporte_escolar'] = $request->boolean('transporte_escolar');
        $validated['restaurante_escolar'] = $request->boolean('restaurante_escolar');
        $validated['internado'] = $request->boolean('internado');
        $validated['repitente'] = $request->boolean('repitente');

        Estudiante::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Estudiante guardado correctamente.');
    }

    public function destroy(Estudiante $estudiante): RedirectResponse
    {
        $estudiante->delete();

        return back()->with('status', 'Estudiante eliminado.');
    }
}
