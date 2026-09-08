<?php

namespace App\Http\Controllers\Comportamiento;

use App\Http\Controllers\Controller;
use App\Models\Acta;
use App\Models\ColegioDato;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActaController extends Controller
{
    public const CATEGORIAS = [
        'comite-convivencia' => 'Comité de convivencia',
        'auditoria' => 'Auditoría (apertura/cierre)',
        'consejo-directivo' => 'Consejo directivo',
        'consejo-academico' => 'Consejo académico',
        'comite-alimentacion' => 'Comité de alimentación escolar',
        'comision-evaluacion' => 'Comisión de evaluación',
        'compromiso-academico' => 'Compromiso académico',
        'nivelacion' => 'Nivelación',
        'reuniones-varias' => 'Reuniones varias',
    ];

    public function index(Request $request, string $categoria): View
    {
        abort_unless(array_key_exists($categoria, self::CATEGORIAS), 404);

        $label = self::CATEGORIAS[$categoria];

        return view('comportamiento.actas', [
            'categoriaSlug' => $categoria,
            'categoriaLabel' => $label,
            'actas' => Acta::with('registradoPor')->where('categoria', $label)->orderByDesc('fecha')->get(),
        ]);
    }

    public function store(Request $request, string $categoria): RedirectResponse
    {
        abort_unless(array_key_exists($categoria, self::CATEGORIAS), 404);

        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'fecha' => ['required', 'date'],
            'asistentes' => ['nullable', 'string'],
            'desarrollo' => ['required', 'string'],
            'compromisos' => ['nullable', 'string'],
        ]);

        Acta::create([
            ...$validated,
            'categoria' => self::CATEGORIAS[$categoria],
            'registrado_por_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Acta guardada correctamente.');
    }

    public function imprimir(Acta $acta): View
    {
        return view('comportamiento.acta-imprimir', [
            'acta' => $acta->load('registradoPor'),
            'asistentes' => collect(preg_split('/\r\n|\r|\n/', (string) $acta->asistentes))
                ->map(fn ($linea) => trim($linea))
                ->filter()
                ->values(),
            'colegio' => ColegioDato::actual(),
        ]);
    }

    public function destroy(Acta $acta): RedirectResponse
    {
        $acta->delete();

        return back()->with('status', 'Acta eliminada.');
    }
}
