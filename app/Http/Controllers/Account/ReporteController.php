<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ReporteController extends Controller
{
    public const FORMATOS = [
        'pantalla' => 'En pantalla',
        'imprimible' => 'Imprimible',
        'pdf' => 'PDF',
        'csv' => 'CSV / Excel',
    ];

    public function index(Request $request): View
    {
        $reportes = self::disponiblesPara($request->user());
        $categorias = config('reportes.categorias');

        return view('account.reportes.index', [
            'grupos' => $reportes->groupBy('categoria')
                ->sortBy(fn ($items, $clave) => array_search($clave, array_keys($categorias), true)),
            'categorias' => $categorias,
            'formatos' => self::FORMATOS,
            'total' => $reportes->count(),
        ]);
    }

    /** Reportes del catálogo que el usuario puede abrir según su rol y permisos de módulo. */
    public static function disponiblesPara(User $user): Collection
    {
        return collect(config('reportes.reportes'))
            ->filter(fn ($r) => in_array($user->role?->value, $r['roles'], true))
            ->filter(fn ($r) => empty($r['permiso']) || $user->puedeAcceder($r['permiso']))
            ->values();
    }
}
