<?php

namespace App\Http\Controllers\Academico;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Asignacion;
use App\Models\Documento;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DocumentoController extends Controller
{
    public const CATEGORIAS = [
        'pei' => ['label' => 'P.E.I.', 'titulo_singular' => 'documento', 'extra' => null],
        'siee' => ['label' => 'S.I.E.E.', 'titulo_singular' => 'documento', 'extra' => null],
        'manual-convivencia' => ['label' => 'Manual de convivencia', 'titulo_singular' => 'documento', 'extra' => null],
        'proyectos' => ['label' => 'Proyectos', 'titulo_singular' => 'proyecto', 'extra' => null],
        'guias-talleres' => ['label' => 'Guías/talleres', 'titulo_singular' => 'guía o taller', 'extra' => 'asignacion'],
        'planes-area' => ['label' => 'Planes de área', 'titulo_singular' => 'plan', 'extra' => 'area'],
        'plan-aula' => ['label' => 'Plan de aula', 'titulo_singular' => 'plan de aula', 'extra' => 'asignacion'],

        // S.G.C. — Caracterización
        'caracterizacion-directiva' => ['label' => 'Caracterización directiva', 'titulo_singular' => 'documento', 'extra' => null],
        'caracterizacion-academica' => ['label' => 'Caracterización académica', 'titulo_singular' => 'documento', 'extra' => null],
        'caracterizacion-administrativa' => ['label' => 'Caracterización administrativa', 'titulo_singular' => 'documento', 'extra' => null],
        'caracterizacion-comunidad' => ['label' => 'Caracterización de la comunidad', 'titulo_singular' => 'documento', 'extra' => null],

        // S.G.C. — Manual de calidad
        'manual-info-institucional' => ['label' => 'Manual de calidad — Información institucional', 'titulo_singular' => 'documento', 'extra' => null],
        'manual-sgc' => ['label' => 'Manual de calidad — Sistema de gestión de calidad', 'titulo_singular' => 'documento', 'extra' => null],
        'manual-gestion-procesos' => ['label' => 'Manual de calidad — Gestión de procesos', 'titulo_singular' => 'documento', 'extra' => null],
        'manual-desarrollo-sistema' => ['label' => 'Manual de calidad — Desarrollo del sistema', 'titulo_singular' => 'documento', 'extra' => null],
        'manual-responsabilidad-direccion' => ['label' => 'Manual de calidad — Responsabilidad de la dirección', 'titulo_singular' => 'documento', 'extra' => null],
        'manual-gestion-recursos' => ['label' => 'Manual de calidad — Gestión de recursos', 'titulo_singular' => 'documento', 'extra' => null],
        'manual-realizacion-producto' => ['label' => 'Manual de calidad — Realización del producto', 'titulo_singular' => 'documento', 'extra' => null],
        'manual-medicion-analisis' => ['label' => 'Manual de calidad — Medición, análisis y mejora', 'titulo_singular' => 'documento', 'extra' => null],

        // S.G.C. — Información documental
        'informacion-conservada' => ['label' => 'Información documental conservada', 'titulo_singular' => 'documento', 'extra' => null],
        'informacion-mantenida' => ['label' => 'Información documental mantenida', 'titulo_singular' => 'documento', 'extra' => null],

        // S.G.C. — Matriz
        'matriz-comunicacion' => ['label' => 'Matriz de comunicación', 'titulo_singular' => 'documento', 'extra' => null],
        'matriz-partes-interesadas' => ['label' => 'Matriz de partes interesadas', 'titulo_singular' => 'documento', 'extra' => null],
        'matriz-planificacion-objetivos' => ['label' => 'Matriz de planificación de objetivos', 'titulo_singular' => 'documento', 'extra' => null],

        // S.G.C. — Auditoría
        'auditoria-programa' => ['label' => 'Programa de auditoría', 'titulo_singular' => 'documento', 'extra' => null],
        'auditoria-plan' => ['label' => 'Plan de auditoría', 'titulo_singular' => 'documento', 'extra' => null],
        'auditoria-lista-verificacion' => ['label' => 'Lista de verificación de auditoría', 'titulo_singular' => 'documento', 'extra' => null],
        'auditoria-informe' => ['label' => 'Informe de auditoría', 'titulo_singular' => 'documento', 'extra' => null],
        'auditoria-evaluacion-auditores' => ['label' => 'Evaluación de auditores', 'titulo_singular' => 'documento', 'extra' => null],
        'auditoria-evaluacion-interna' => ['label' => 'Evaluación auditoría interna', 'titulo_singular' => 'documento', 'extra' => null],

        // S.G.C. — Riesgo / Formación / Formatos
        'riesgo-contexto-estrategico' => ['label' => 'Contexto estratégico', 'titulo_singular' => 'documento', 'extra' => null],
        'formacion-programa' => ['label' => 'Programa de formación/capacitación', 'titulo_singular' => 'documento', 'extra' => null],
        'formacion-verificacion' => ['label' => 'Verificación de capacitación', 'titulo_singular' => 'documento', 'extra' => null],
        'formatos-varios' => ['label' => 'Formatos varios', 'titulo_singular' => 'formato', 'extra' => null],

        // Varios — Web institucional
        'web-galeria-fotos' => ['label' => 'Galería de fotos', 'titulo_singular' => 'foto', 'extra' => null],
        'web-imagenes-principal' => ['label' => 'Imágenes de la página principal', 'titulo_singular' => 'imagen', 'extra' => null],
        'web-circulares' => ['label' => 'Circulares', 'titulo_singular' => 'circular', 'extra' => null],
        'web-normatividad' => ['label' => 'Normatividad', 'titulo_singular' => 'documento', 'extra' => null],
        'web-licitaciones-informes' => ['label' => 'Licitaciones e informes', 'titulo_singular' => 'documento', 'extra' => null],
        'web-planeacion' => ['label' => 'Planeación institucional (web)', 'titulo_singular' => 'documento', 'extra' => null],
        'web-presupuesto' => ['label' => 'Presupuesto (web)', 'titulo_singular' => 'documento', 'extra' => null],

        // Histórico
        'antes-webcolegios' => ['label' => 'Antes de Webcolegios', 'titulo_singular' => 'documento', 'extra' => null],
    ];

    /** Categorías que un docente puede consultar (solo lectura). */
    public const DOCENTE_LECTURA = ['pei', 'siee', 'manual-convivencia', 'planes-area', 'proyectos'];

    /** Categorías donde un docente sube y elimina documentos de sus propias asignaciones. */
    public const DOCENTE_EDICION = ['plan-aula', 'guias-talleres'];

    public static function puedeSubir(User $user, string $categoria): bool
    {
        return $user->role !== UserRole::Docente || in_array($categoria, self::DOCENTE_EDICION, true);
    }

    public static function puedeEliminar(User $user, Documento $documento): bool
    {
        if ($user->role !== UserRole::Docente) {
            return true;
        }

        $editables = array_map(fn ($slug) => self::CATEGORIAS[$slug]['label'], self::DOCENTE_EDICION);

        return in_array($documento->categoria, $editables, true)
            && $documento->asignacion?->docente_id === $user->id;
    }

    public function index(Request $request, string $categoria): View
    {
        abort_unless(array_key_exists($categoria, self::CATEGORIAS), 404);
        abort_if(
            $request->user()->role === UserRole::Docente
                && ! in_array($categoria, [...self::DOCENTE_LECTURA, ...self::DOCENTE_EDICION], true),
            403
        );

        $meta = self::CATEGORIAS[$categoria];

        return view('academico.documentos.index', [
            'categoriaSlug' => $categoria,
            'categoriaLabel' => $meta['label'],
            'tituloSingular' => $meta['titulo_singular'],
            'extra' => $meta['extra'],
            'puedeSubir' => self::puedeSubir($request->user(), $categoria),
            'documentos' => Documento::with(['area', 'asignacion'])
                ->where('categoria', $meta['label'])
                ->latest()
                ->get(),
            'areas' => $meta['extra'] === 'area' ? Area::orderBy('nombre')->get() : collect(),
            'asignaciones' => $meta['extra'] === 'asignacion'
                ? Asignacion::with(['grupo.curso.grado', 'area', 'docente'])
                    ->when($request->user()->role === UserRole::Docente, fn ($q) => $q->where('docente_id', $request->user()->id))
                    ->get()
                : collect(),
        ]);
    }

    public function store(Request $request, string $categoria): RedirectResponse
    {
        abort_unless(array_key_exists($categoria, self::CATEGORIAS), 404);
        abort_unless(self::puedeSubir($request->user(), $categoria), 403);

        $meta = self::CATEGORIAS[$categoria];

        $rules = [
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'archivo' => ['required', 'file', 'max:10240'],
        ];

        if ($meta['extra'] === 'area') {
            $rules['area_id'] = ['required', 'exists:areas,id'];
        } elseif ($meta['extra'] === 'asignacion') {
            $rules['asignacion_id'] = ['required', 'exists:asignaciones,id'];
        }

        $validated = $request->validate($rules);

        if ($request->user()->role === UserRole::Docente) {
            abort_unless(
                Asignacion::whereKey($validated['asignacion_id'] ?? null)->where('docente_id', $request->user()->id)->exists(),
                403
            );
        }

        if (! $request->file('archivo')->isValid()) {
            return back()->withErrors(['archivo' => 'El archivo subido no es válido.'])->withInput();
        }

        $validated['archivo_path'] = $request->file('archivo')->store('documentos', 'public');
        $validated['categoria'] = $meta['label'];
        unset($validated['archivo']);

        Documento::create($validated);

        return back()->with('status', ucfirst($meta['titulo_singular']).' guardado correctamente.');
    }

    public function destroy(Request $request, Documento $documento): RedirectResponse
    {
        abort_unless(self::puedeEliminar($request->user(), $documento), 403);

        Storage::disk('public')->delete($documento->archivo_path);
        $documento->delete();

        return back()->with('status', 'Documento eliminado.');
    }
}
