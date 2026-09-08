<?php

namespace App\Http\Controllers\Academico;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\EventoAcademico;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventoAcademicoController extends Controller
{
    private const ROLES_SIN_EDICION = [UserRole::Estudiante, UserRole::Acudiente];

    public const CATEGORIAS = [
        'calendario' => 'Calendario académico',
        'cronograma' => 'Cronograma de actividades',
    ];

    public function index(Request $request, string $categoria): View
    {
        abort_unless(array_key_exists($categoria, self::CATEGORIAS), 404);

        $label = self::CATEGORIAS[$categoria];

        return view('academico.planeacion.index', [
            'categoriaSlug' => $categoria,
            'categoriaLabel' => $label,
            'eventos' => EventoAcademico::with('responsable')
                ->where('categoria', $label)
                ->orderBy('fecha_inicio')
                ->get(),
            'usuarios' => User::orderBy('name')->get(),
            'editando' => $request->filled('editar')
                ? EventoAcademico::where('categoria', $label)->find($request->integer('editar'))
                : null,
        ]);
    }

    public function store(Request $request, string $categoria): RedirectResponse
    {
        abort_unless(array_key_exists($categoria, self::CATEGORIAS), 404);
        abort_if(in_array($request->user()->role, self::ROLES_SIN_EDICION, true), 403);

        $validated = $request->validate([
            'id' => ['nullable', 'exists:eventos_academicos,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'responsable_id' => ['nullable', 'exists:users,id'],
        ]);

        $validated['categoria'] = self::CATEGORIAS[$categoria];

        EventoAcademico::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Evento guardado correctamente.');
    }

    public function destroy(Request $request, EventoAcademico $evento): RedirectResponse
    {
        abort_if(in_array($request->user()->role, self::ROLES_SIN_EDICION, true), 403);

        $evento->delete();

        return back()->with('status', 'Evento eliminado.');
    }
}
